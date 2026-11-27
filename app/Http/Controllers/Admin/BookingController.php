<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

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
            'status' => 'on_progress',
            'estimasi_selesai' => $data['estimasi_selesai'] ?? null,
            'reschedule_diminta' => false,
        ]);

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Booking disetujui, status berubah menjadi On Progress.');
    }

    public function reject(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->withErrors(['status' => 'Hanya booking berstatus Pending yang bisa ditolak.']);
        }

        $booking->update(['status' => 'rejected', 'reschedule_diminta' => false]);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking ditolak.');
    }
}