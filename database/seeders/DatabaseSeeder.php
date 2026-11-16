<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Motor;
use App\Models\Payment;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (hanya bisa dibuat lewat seeder)
        User::create([
            'name' => 'Admin Vroom',
            'email' => 'admin@vroom.test',
            'no_hp' => '081200000000',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // Customer contoh
        $customer = User::create([
            'name' => 'Budi Customer',
            'email' => 'budi@vroom.test',
            'no_hp' => '081234567890',
            'role' => 'customer',
            'password' => Hash::make('password'),
        ]);

        // Layanan (harga hanya contoh, silakan sesuaikan)
        $servis = Service::create(['nama_layanan' => 'Servis Berkala', 'harga' => 75000, 'deskripsi' => 'Pemeriksaan dan perawatan rutin']);
        Service::create(['nama_layanan' => 'Ganti Oli', 'harga' => 30000, 'deskripsi' => 'Jasa penggantian oli mesin']);
        Service::create(['nama_layanan' => 'Ganti Spare Part', 'harga' => 25000, 'deskripsi' => 'Jasa pemasangan spare part']);

        // Slot jadwal 14 hari ke depan (Minggu libur, 12:00 ishoma)
        $jamSlots = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00'];
        for ($i = 0; $i < 14; $i++) {
            $tanggal = today()->addDays($i);
            if ($tanggal->isSunday()) {
                continue;
            }
            foreach ($jamSlots as $jam) {
                Schedule::create(['tanggal' => $tanggal, 'jam' => $jam, 'kuota' => 1]);
            }
        }

        // Motor contoh
        $motor = Motor::create([
            'user_id' => $customer->id,
            'plat_nomor' => 'D 1234 AB',
            'merek' => 'Honda',
            'tipe' => 'Beat',
        ]);

        // Booking contoh untuk hari ini, satu per status
        $statuses = ['pending', 'on_progress', 'waiting_payment', 'complete', 'pending'];
        $slotHariIni = Schedule::whereDate('tanggal', today())->orderBy('jam')->get();

        foreach ($statuses as $i => $status) {
            if (! isset($slotHariIni[$i])) {
                break; // kalau hari ini Minggu, slot tidak ada
            }

            $booking = Booking::create([
                'user_id' => $customer->id,
                'motor_id' => $motor->id,
                'schedule_id' => $slotHariIni[$i]->id,
                'service_id' => $servis->id,
                'keluhan' => 'Rem depan terasa berat',
                'jarak_tempuh' => 12000,
                'status' => $status,
                'reschedule_diminta' => $i === 4,
            ]);

            if ($status === 'waiting_payment') {
                Payment::create(['booking_id' => $booking->id, 'metode' => 'Transfer', 'jumlah' => 100000]);
            }
            if ($status === 'complete') {
                Payment::create([
                    'booking_id' => $booking->id, 'metode' => 'Tunai', 'jumlah' => 75000,
                    'waktu_bayar' => now(), 'no_kuitansi' => 'VRM-0001',
                ]);
            }
        }
    }
}