<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        // Hanya pembayaran yang sudah dikonfirmasi (waktu_bayar terisi)
        $query = Payment::with(['booking.user', 'booking.service'])
            ->whereNotNull('waktu_bayar')
            ->when($request->dari, fn ($q, $d) => $q->whereDate('waktu_bayar', '>=', $d))
            ->when($request->sampai, fn ($q, $s) => $q->whereDate('waktu_bayar', '<=', $s));

        $totalPendapatan = (clone $query)->sum('jumlah');
        $jumlahTransaksi = (clone $query)->count();

        $payments = $query->latest('waktu_bayar')->paginate(10)->withQueryString();

        return view('admin.transactions.index', compact('payments', 'totalPendapatan', 'jumlahTransaksi'));
    }
}