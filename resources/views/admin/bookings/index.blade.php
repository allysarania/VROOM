@extends('layouts.admin')

@section('title', 'Daftar Booking')

@section('content')
@php
    $tabs = [
        ''                => 'Semua',
        'pending'         => 'Pending',
        'on_progress'     => 'On Progress',
        'waiting_payment' => 'Waiting Payment',
        'complete'        => 'Complete',
        'rejected'        => 'Ditolak',
    ];
@endphp

<div class="mb-4 flex flex-wrap gap-2">
    @foreach ($tabs as $key => $label)
        <a href="{{ route('admin.bookings.index', $key ? ['status' => $key] : []) }}"
           class="rounded-full px-4 py-1.5 text-sm font-medium {{ request('status', '') === $key ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 shadow-sm hover:bg-slate-50' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="overflow-x-auto rounded-xl bg-white shadow">
    <table class="w-full text-left text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-5 py-3">Jadwal</th>
                <th class="px-5 py-3">Customer</th>
                <th class="px-5 py-3">Motor</th>
                <th class="px-5 py-3">Layanan</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($bookings as $b)
                <tr>
                    <td class="px-5 py-3">
                        {{ \Carbon\Carbon::parse($b->schedule->tanggal)->format('d M Y') }},
                        {{ substr($b->schedule->jam, 0, 5) }}
                    </td>
                    <td class="px-5 py-3">{{ $b->user->name }}</td>
                    <td class="px-5 py-3">{{ $b->motor->merek }} {{ $b->motor->tipe }}<br>
                        <span class="text-xs text-gray-400">{{ $b->motor->plat_nomor }}</span></td>
                    <td class="px-5 py-3">{{ $b->service->nama_layanan }}</td>
                    <td class="px-5 py-3">
                        <x-status-badge :status="$b->status" />
                        @if ($b->reschedule_diminta)
                            <span class="ml-1 text-xs text-red-600">reschedule</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('admin.bookings.show', $b) }}" class="text-blue-600 hover:underline">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Tidak ada booking.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $bookings->links() }}</div>
@endsection