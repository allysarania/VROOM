<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Payment;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['user', 'motor', 'service', 'schedule'])
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'motor', 'service', 'schedule', 'items', 'payment']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Request $request, Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->withErrors(['status' => 'Hanya booking berstatus Pending yang bisa disetujui.']);
        }

        $data = $request->validate([
            'estimasi_selesai' => ['nullable', 'date'],
        ]);

        $booking->update([
            'status'             => 'on_progress',
            'estimasi_selesai'   => $data['estimasi_selesai'] ?? null,
            'reschedule_diminta' => false,
        ]);

        $booking->load(['user', 'service', 'schedule']);

        $this->kirimWa($booking->user->no_hp,
            "Halo {$booking->user->name}, booking servis kamu DISETUJUI.\n\n"
            . "Layanan: {$booking->service->nama_layanan}\n"
            . 'Jadwal: ' . Carbon::parse($booking->schedule->tanggal)->format('d M Y')
            . ', ' . substr($booking->schedule->jam, 0, 5) . "\n"
            . 'Estimasi selesai: ' . ($booking->estimasi_selesai?->format('d M Y, H:i') ?? '-') . "\n"
            . 'Status: On Progress'
        );

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Booking disetujui, status berubah menjadi On Progress.');
    }

    public function reject(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->withErrors(['status' => 'Hanya booking berstatus Pending yang bisa ditolak.']);
        }

        $booking->update(['status' => 'rejected', 'reschedule_diminta' => false]);

        $this->kirimWa($booking->user->no_hp,
            "Halo {$booking->user->name}, mohon maaf booking servis kamu belum bisa kami proses. "
            . 'Silakan pilih jadwal lain di Vroom atau hubungi bengkel.'
        );

        return redirect()->route('admin.bookings.index')->with('success', 'Booking ditolak.');
    }

        // Admin meminta customer memilih jadwal baru (customer dikabari lewat WhatsApp)
    public function requestReschedule(Request $request, Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->withErrors(['status' => 'Reschedule hanya bisa diminta untuk booking Pending.']);
        }

        $data = $request->validate([
            'catatan' => ['nullable', 'string', 'max:200'],
        ]);

        $booking->load(['user', 'schedule']);

        $this->kirimWa($booking->user->no_hp,
            "Halo {$booking->user->name}, jadwal servis kamu ("
            . Carbon::parse($booking->schedule->tanggal)->format('d M Y')
            . ', ' . substr($booking->schedule->jam, 0, 5) . ") perlu diubah.\n\n"
            . (! empty($data['catatan']) ? "Catatan admin: {$data['catatan']}\n\n" : '')
            . 'Silakan buka Vroom, masuk ke Booking Saya, pilih Detail, lalu klik Ajukan Reschedule '
            . 'untuk memilih jadwal baru yang tersedia.'
        );

        return back()->with('success', 'Permintaan reschedule dikirim ke customer lewat WhatsApp.');
    }

    // ---------- Rincian biaya ----------

    public function addItem(Request $request, Booking $booking)
    {
        abort_unless($this->bolehUbahBiaya($booking), 403, 'Rincian biaya terkunci.');

        $data = $request->validate([
            'keterangan' => ['required', 'string', 'max:100'],
            'biaya'      => ['required', 'integer', 'min:0', 'max:100000000'],
        ]);

        $booking->items()->create($data);

        return back()->with('success', 'Item biaya ditambahkan.');
    }

    public function removeItem(Booking $booking, BookingItem $item)
    {
        abort_unless($this->bolehUbahBiaya($booking), 403, 'Rincian biaya terkunci.');
        abort_unless($item->booking_id === $booking->id, 404);

        $item->delete();

        return back()->with('success', 'Item biaya dihapus.');
    }

    // Tombol "Selesai Dikerjakan": On Progress -> Waiting Payment, rincian dikunci
    public function finish(Booking $booking)
    {
        if ($booking->status !== 'on_progress') {
            return back()->withErrors(['status' => 'Hanya booking On Progress yang bisa diselesaikan.']);
        }

        $booking->update([
            'status'     => 'waiting_payment',
            'biaya_jasa' => $booking->service->harga,
        ]);

        $booking->load(['user', 'items']);

        $this->kirimWa($booking->user->no_hp,
            "Halo {$booking->user->name}, servis motor kamu sudah SELESAI.\n\n"
            . 'Total biaya: Rp ' . number_format($booking->total_biaya, 0, ',', '.') . "\n"
            . "Status: Waiting Payment\n\n"
            . 'Buka Vroom untuk melihat kuitansi dan melakukan pembayaran.'
        );

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Pengerjaan selesai. Status berubah menjadi Waiting Payment dan rincian biaya dikunci.');
    }

    // Simpan perubahan saat mode edit: perbarui jumlah pembayaran dan beri tahu customer
    public function saveEdit(Booking $booking)
    {
        $booking->load(['user', 'items', 'payment']);

        abort_unless(
            $booking->status === 'waiting_payment' && (! $booking->payment || ! $booking->payment->waktu_bayar),
            403
        );

        $booking->payment?->update(['jumlah' => $booking->total_biaya]);

        $this->kirimWa($booking->user->no_hp,
            "Halo {$booking->user->name}, rincian biaya servis kamu diperbarui.\n\n"
            . 'Total terbaru: Rp ' . number_format($booking->total_biaya, 0, ',', '.') . "\n"
            . 'Buka Vroom untuk melihat kuitansi terbaru.'
        );

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Perubahan rincian biaya disimpan dan customer sudah diberi tahu.');
    }

    // ---------- Pembayaran ----------

    public function confirmPayment(Request $request, Booking $booking)
    {
        if ($booking->status !== 'waiting_payment') {
            return back()->withErrors(['status' => 'Hanya booking Waiting Payment yang bisa dikonfirmasi pembayarannya.']);
        }

        $data = $request->validate([
            'metode' => ['required', 'in:Tunai,Transfer,E-Wallet'],
        ]);

        $booking->load(['user', 'items', 'payment']);

        DB::transaction(function () use ($booking, $data) {
            $payment = Payment::updateOrCreate(
                ['booking_id' => $booking->id],
                ['metode' => $data['metode'], 'jumlah' => $booking->total_biaya, 'waktu_bayar' => now()]
            );

            if (! $payment->no_kuitansi) {
                $payment->update([
                    'no_kuitansi' => 'VRM-' . now()->format('Ymd') . '-' . str_pad($payment->id, 4, '0', STR_PAD_LEFT),
                ]);
            }

            $booking->update(['status' => 'complete']);
        });

        $booking->load('payment');

        $this->kirimWa($booking->user->no_hp,
            "Halo {$booking->user->name}, pembayaran kamu sudah DIKONFIRMASI. Terima kasih!\n\n"
            . 'No. kuitansi: ' . $booking->payment->no_kuitansi . "\n"
            . 'Total: Rp ' . number_format($booking->payment->jumlah, 0, ',', '.') . "\n"
            . 'Status: Complete'
        );

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Pembayaran dikonfirmasi. Status berubah menjadi Complete.');
    }

    // ---------- Pembantu ----------

    private function bolehUbahBiaya(Booking $booking): bool
    {
        if ($booking->status === 'on_progress') {
            return true;
        }

        $booking->loadMissing('payment');

        return $booking->status === 'waiting_payment'
            && (! $booking->payment || ! $booking->payment->waktu_bayar);
    }

    private function kirimWa(?string $nomor, string $pesan): void
    {
        dispatch(fn () => app(WhatsAppService::class)->send($nomor, $pesan))->afterResponse();
    }
}