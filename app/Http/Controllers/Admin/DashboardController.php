<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        // Jumlah booking per status
        $counts = Booking::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Booking hari ini, urut berdasarkan jam
        $todayBookings = Booking::with(['user', 'service', 'schedule'])
            ->whereHas('schedule', fn ($q) => $q->whereDate('tanggal', today()))
            ->get()
            ->sortBy('schedule.jam');

        // Panel "Perlu Tindakan"
        $needAction = [
            'Booking pending' => $counts['pending'] ?? 0,
            'Permintaan reschedule' => Booking::where('reschedule_diminta', true)->count(),
            'Pembayaran perlu dikonfirmasi' => Booking::where('status', 'waiting_payment')
                ->whereHas('payment', fn ($q) => $q->whereNull('waktu_bayar'))
                ->count(),
        ];

        return view('admin.dashboard', compact('counts', 'todayBookings', 'needAction'));
    }
}