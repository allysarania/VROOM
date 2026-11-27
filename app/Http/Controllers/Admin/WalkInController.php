<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Motor;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class WalkInController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('nama_layanan')->get();

        $slots = Schedule::whereDate('tanggal', today())
            ->withCount(['bookings as terisi' => fn ($q) => $q->whereNotIn('status', ['cancelled', 'rejected'])])
            ->orderBy('jam')
            ->get();

        $walkIns = Booking::with(['user', 'motor', 'service', 'schedule'])
            ->where('is_walk_in', true)
            ->latest()
            ->take(10)
            ->get();

        return view('admin.walkin.index', compact('services', 'slots', 'walkIns'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'         => ['required', 'string', 'max:100'],
            'no_hp'        => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'merek'        => ['required', 'string', 'max:50'],
            'tipe'         => ['required', 'string', 'max:50'],
            'plat_nomor'   => ['required', 'string', 'max:15'],
            'jarak_tempuh' => ['required', 'integer', 'min:0', 'max:1000000'],
            'service_id'   => ['required', 'exists:services,id'],
            'schedule_id'  => ['required', 'exists:schedules,id'],
            'keluhan'      => ['nullable', 'string', 'max:500'],
        ]);

        return DB::transaction(function () use ($data) {
            $schedule = Schedule::lockForUpdate()->findOrFail($data['schedule_id']);

            if (substr((string) $schedule->tanggal, 0, 10) !== today()->format('Y-m-d')) {
                return back()->withErrors(['schedule_id' => 'Walk-in hanya bisa memakai slot hari ini.'])->withInput();
            }

            $terisi = Booking::where('schedule_id', $schedule->id)
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->count();

            if ($terisi >= $schedule->kuota) {
                return back()->withErrors(['schedule_id' => 'Slot ini sudah penuh, pilih slot lain.'])->withInput();
            }

            // Customer walk-in disimpan sebagai user biasa. Email placeholder dibuat dari nomor HP,
            // jadi customer yang sama (nomor sama) tidak dobel.
            $digits = preg_replace('/\D/', '', $data['no_hp']);
            $user = User::firstOrCreate(
                ['email' => "walkin.{$digits}@walkin.vroom.test"],
                [
                    'name'     => $data['nama'],
                    'no_hp'    => $data['no_hp'],
                    'role'     => 'customer',
                    'password' => Hash::make(Str::random(32)),
                ]
            );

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
                'status'       => 'on_progress',
                'is_walk_in'   => true,
            ]);

            return redirect()->route('admin.walkin.index')
                ->with('success', 'Customer walk-in berhasil dicatat dengan status On Progress.');
        });
    }
}