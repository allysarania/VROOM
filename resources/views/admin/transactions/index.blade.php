@extends('layouts.admin')

@section('title', 'Riwayat Transaksi')

@section('content')

{{-- Filter periode --}}
<form method="GET" action="{{ route('admin.transactions.index') }}"
      class="mb-6 flex flex-wrap items-end gap-3 rounded-xl bg-white p-5 shadow">
    <div>
        <label class="text-sm font-medium">Dari tanggal</label>
        <input type="date" name="dari" value="{{ request('dari') }}"
               class="mt-1 block rounded-lg border-slate-300 text-sm">
    </div>
    <div>
        <label class="text-sm font-medium">Sampai tanggal</label>
        <input type="date" name="sampai" value="{{ request('sampai') }}"
               class="mt-1 block rounded-lg border-slate-300 text-sm">
    </div>
    <button class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-700">Terapkan</button>
    <a href="{{ route('admin.transactions.index') }}" class="px-3 py-2 text-sm text-slate-500 hover:underline">Reset</a>
</form>

{{-- Ringkasan --}}
<div class="mb-6 grid gap-4 sm:grid-cols-2">
    <div class="rounded-xl bg-white p-5 shadow">
        <p class="text-sm text-gray-500">Total pendapatan</p>
        <p class="mt-1 text-3xl font-bold text-green-600">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        <p class="mt-1 text-xs text-gray-400">
            {{ request('dari') || request('sampai') ? 'Sesuai periode yang dipilih' : 'Semua periode' }}
        </p>
    </div>
    <div class="rounded-xl bg-white p-5 shadow">
        <p class="text-sm text-gray-500">Jumlah transaksi</p>
        <p class="mt-1 text-3xl font-bold">{{ $jumlahTransaksi }}</p>
    </div>
</div>

{{-- Tabel --}}
<div class="overflow-x-auto rounded-xl bg-white shadow">
    <table class="w-full text-left text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-5 py-3">Tanggal</th>
                <th class="px-5 py-3">No. Kuitansi</th>
                <th class="px-5 py-3">Customer</th>
                <th class="px-5 py-3">Layanan</th>
                <th class="px-5 py-3">Metode</th>
                <th class="px-5 py-3 text-right">Total</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($payments as $p)
                <tr>
                    <td class="px-5 py-3">{{ $p->waktu_bayar->format('d M Y, H:i') }}</td>
                    <td class="px-5 py-3">{{ $p->no_kuitansi ?? '-' }}</td>
                    <td class="px-5 py-3">{{ $p->booking->user->name }}</td>
                    <td class="px-5 py-3">{{ $p->booking->service->nama_layanan }}</td>
                    <td class="px-5 py-3">{{ $p->metode }}</td>
                    <td class="px-5 py-3 text-right font-medium">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $payments->links() }}</div>
@endsection