<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Admin diarahkan ke dashboard admin
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $services = Service::all();

        // Slot jadwal ke depan + jumlah booking yang sudah mengisi slot
        $schedules = Schedule::whereDate('tanggal', '>=', today())
            ->withCount(['bookings as terisi' => fn ($q) => $q->whereNotIn('status', ['cancelled', 'rejected'])])
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->get();

        // Dikelompokkan per tanggal untuk dipakai di tampilan
        $slots = $schedules
            ->groupBy(fn ($s) => substr((string) $s->tanggal, 0, 10))
            ->map(fn ($grup) => $grup->map(function ($s) {
                $tanggal = substr((string) $s->tanggal, 0, 10);
                $penuh = $s->terisi >= $s->kuota;
                $lewat = $tanggal === today()->format('Y-m-d')
                    && substr($s->jam, 0, 5) <= now()->format('H:i');

                return [
                    'id'       => $s->id,
                    'jam'      => substr($s->jam, 0, 5),
                    'penuh'    => $penuh,
                    'lewat'    => $lewat,
                    'nonaktif' => $penuh || $lewat,
                ];
            })->values());

        // Deretan 14 hari untuk pemilih tanggal
        $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $hari = collect(range(0, 13))->map(function ($i) use ($slots, $namaHari, $namaBulan) {
            $d = today()->addDays($i);
            $list = $slots->get($d->format('Y-m-d'), collect());
            $tersedia = $list->contains('nonaktif', false);

            return [
                'tanggal'  => $d->format('Y-m-d'),
                'hari'     => $namaHari[$d->dayOfWeek],
                'tgl'      => $d->day,
                'bulan'    => $namaBulan[$d->month - 1],
                'tersedia' => $tersedia,
                'ket'      => $d->isSunday() ? 'Libur' : ($tersedia ? '' : 'Penuh'),
            ];
        });

        $bookings = Booking::with(['schedule', 'service', 'motor'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard', compact('services', 'slots', 'hari', 'bookings'));
    }
}
