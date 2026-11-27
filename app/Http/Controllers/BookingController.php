<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Motor;
use App\Models\Payment;
use App\Models\Schedule;
use App\Services\WhatsAppService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'schedule_id'  => ['required', 'exists:schedules,id'],
            'service_id'   => ['required', 'exists:services,id'],
            'keluhan'      => ['nullable', 'string', 'max:500'],
            'merek'        => ['required', 'string', 'max:50'],
            'tipe'         => ['required', 'string', 'max:50'],
            'plat_nomor'   => ['required', 'string', 'max:15'],
            'jarak_tempuh' => ['required', 'integer', 'min:0', 'max:1000000'],
            'no_hp'        => ['required', 'string', 'max:20'],
        ]);

        return DB::transaction(function () use ($data, $request) {
            // Kunci slot supaya tidak ada dua orang yang mengambil slot yang sama
            $schedule = Schedule::lockForUpdate()->findOrFail($data['schedule_id']);

            $tanggal = substr((string) $schedule->tanggal, 0, 10);
            $hariIni = today()->format('Y-m-d');
            $lewat = $tanggal < $hariIni
                || ($tanggal === $hariIni && substr($schedule->jam, 0, 5) <= now()->format('H:i'));

            $terisi = Booking::where('schedule_id', $schedule->id)
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->count();

            if ($lewat || $terisi >= $schedule->kuota) {
                return back()
                    ->withErrors(['schedule_id' => 'Slot ini sudah penuh atau tidak tersedia, silakan pilih slot lain.'])
                    ->withInput();
            }

            $user = $request->user();
            $user->update(['no_hp' => $data['no_hp']]);

            $motor = Motor::firstOrCreate(
                ['user_id' => $user->id, 'plat_nomor' => strtoupper(trim($data['plat_nomor']))],
                ['merek' => $data['merek'], 'tipe' => $data['tipe']]
            );

            $booking = Booking::create([
                'user_id'      => $user->id,
                'motor_id'     => $motor->id,
                'schedule_id'  => $schedule->id,
                'service_id'   => $data['service_id'],
                'keluhan'      => $data['keluhan'] ?? null,
                'jarak_tempuh' => $data['jarak_tempuh'],
                'status'       => 'pending',
            ]);

            $booking->load(['service', 'motor', 'schedule']);

            $pesan = "Halo {$user->name}, booking servis kamu di Vroom sudah kami terima.\n\n"
                . "Layanan: {$booking->service->nama_layanan}\n"
                . "Motor: {$booking->motor->merek} {$booking->motor->tipe} ({$booking->motor->plat_nomor})\n"
                . 'Jadwal: ' . Carbon::parse($booking->schedule->tanggal)->format('d M Y')
                . ', ' . substr($booking->schedule->jam, 0, 5) . "\n"
                . "Status: Pending (menunggu persetujuan admin)\n\n"
                . 'Simpan pesan ini sebagai bukti reservasi.';

            $nomor = $user->no_hp;
            dispatch(fn () => app(WhatsAppService::class)->send($nomor, $pesan))->afterResponse();

            return redirect()->route('dashboard')
                ->with('success', 'Booking berhasil dibuat. Status: Pending, menunggu persetujuan admin.');
        });
    }

    // Detail booking + stepper + pembayaran
    public function show(Booking $booking)
    {
        abort_unless($this->milikSaya($booking), 403);

        $booking->load(['service', 'motor', 'schedule', 'items', 'payment']);

        return view('booking.show', compact('booking'));
    }

    // Customer memilih metode dan menekan "Bayar"; admin yang mengonfirmasi
    public function pay(Request $request, Booking $booking)
    {
        abort_unless($this->milikSaya($booking), 403);

        $booking->load(['items', 'payment']);

        if ($booking->status !== 'waiting_payment') {
            return back()->withErrors(['metode' => 'Booking ini belum bisa dibayar.']);
        }

        if ($booking->payment) {
            return back()->withErrors(['metode' => 'Pembayaran sudah diajukan, tunggu konfirmasi admin.']);
        }

        $data = $request->validate([
            'metode' => ['required', 'in:Tunai,Transfer,E-Wallet'],
        ]);

        Payment::create([
            'booking_id' => $booking->id,
            'metode'     => $data['metode'],
            'jumlah'     => $booking->total_biaya,
        ]);

        return redirect()->route('booking.show', $booking)
            ->with('success', 'Pembayaran diajukan. Menunggu konfirmasi admin.');
    }

    // Unduh kuitansi PDF (customer pemilik booking atau admin)
    public function receipt(Booking $booking)
    {
        abort_unless($this->milikSaya($booking) || auth()->user()->role === 'admin', 403);

        if (! in_array($booking->status, ['waiting_payment', 'complete'])) {
            return back()->withErrors(['status' => 'Kuitansi tersedia setelah servis selesai dikerjakan.']);
        }

        $booking->load(['user', 'service', 'motor', 'schedule', 'items', 'payment']);

        $nama = $booking->payment?->no_kuitansi ?? 'booking-' . $booking->id;

        return Pdf::loadView('pdf.kuitansi', compact('booking'))
            ->setPaper('a5')
            ->download("kuitansi-{$nama}.pdf");
    }

    private function milikSaya(Booking $booking): bool
    {
        return (int) $booking->user_id === (int) auth()->id();
    }
}