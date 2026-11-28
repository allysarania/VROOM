<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Schedule;

class SlotService
{
    private const JAM_SLOT = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00'];

    /**
     * Membuat slot jadwal yang belum ada untuk N hari ke depan.
     * Hari Minggu dilewati. Slot yang sudah ada tidak diubah.
     */
    public function pastikanSlotAda(int $hari = 14): void
    {
        $sudahAda = array_flip(
            Schedule::whereBetween('tanggal', [
                today()->format('Y-m-d'),
                today()->addDays($hari - 1)->format('Y-m-d'),
            ])
                ->get(['tanggal', 'jam'])
                ->map(fn ($s) => substr((string) $s->tanggal, 0, 10) . ' ' . substr($s->jam, 0, 5))
                ->all()
        );

        $baru = [];
        $sekarang = now();

        for ($i = 0; $i < $hari; $i++) {
            $tanggal = today()->addDays($i);

            if ($tanggal->isSunday()) {
                continue;
            }

            foreach (self::JAM_SLOT as $jam) {
                $kunci = $tanggal->format('Y-m-d') . ' ' . $jam;

                if (! isset($sudahAda[$kunci])) {
                    $baru[] = [
                        'tanggal'    => $tanggal->format('Y-m-d'),
                        'jam'        => $jam . ':00',
                        'kuota'      => 1,
                        'created_at' => $sekarang,
                        'updated_at' => $sekarang,
                    ];
                }
            }
        }

        if ($baru) {
            Schedule::insertOrIgnore($baru);
        }
    }

    /**
     * Mengembalikan [$slots, $hari] untuk pemilih tanggal dan jam.
     * Kalau $booking diisi (mode reschedule), booking itu tidak dihitung sebagai pengisi slot.
     */
    public function build(?Booking $booking = null): array
    {
        $this->pastikanSlotAda();

        $saatIni = $booking?->schedule_id;

        $schedules = Schedule::whereDate('tanggal', '>=', today())
            ->withCount(['bookings as terisi' => function ($q) use ($booking) {
                $q->whereNotIn('status', ['cancelled', 'rejected']);

                if ($booking) {
                    $q->where('bookings.id', '!=', $booking->id);
                }
            }])
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->get();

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

        $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $hari = collect(range(0, 13))->map(function ($i) use ($slots, $namaHari, $namaBulan, $saatIni) {
            $d = today()->addDays($i);
            $list = $slots->get($d->format('Y-m-d'), collect());
            $tersedia = $list->contains(fn ($j) => ! $j['nonaktif'] && $j['id'] !== $saatIni);

            return [
                'tanggal'  => $d->format('Y-m-d'),
                'hari'     => $namaHari[$d->dayOfWeek],
                'tgl'      => $d->day,
                'bulan'    => $namaBulan[$d->month - 1],
                'tersedia' => $tersedia,
                'ket'      => $d->isSunday() ? 'Libur' : ($tersedia ? '' : 'Penuh'),
            ];
        });

        return [$slots, $hari];
    }
}