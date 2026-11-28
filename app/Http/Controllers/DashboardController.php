<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Services\SlotService;

class DashboardController extends Controller
{
    public function index(SlotService $slotService)
    {
        $user = auth()->user();

        // Admin diarahkan ke dashboard admin
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $services = Service::all();

        [$slots, $hari] = $slotService->build();

        $bookings = Booking::with(['schedule', 'service', 'motor'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard', compact('services', 'slots', 'hari', 'bookings'));
    }
}