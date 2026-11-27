<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Motor;
use App\Models\Schedule;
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

            Booking::create([
                'user_id'      => $user->id,
                'motor_id'     => $motor->id,
                'schedule_id'  => $schedule->id,
                'service_id'   => $data['service_id'],
                'keluhan'      => $data['keluhan'] ?? null,
                'jarak_tempuh' => $data['jarak_tempuh'],
                'status'       => 'pending',
            ]);

            return redirect()->route('dashboard')
                ->with('success', 'Booking berhasil dibuat. Status: Pending, menunggu persetujuan admin.');
        });
    }
}