@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
@php
    $cards = [
        ['pending',         'Pending',         'text-yellow-600'],
        ['on_progress',     'On Progress',     'text-blue-600'],
        ['waiting_payment', 'Waiting Payment', 'text-orange-600'],
        ['complete',        'Complete',        'text-green-600'],
    ];
@endphp

{{-- 4 kartu ringkasan status --}}
<div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    @foreach ($cards as [$key, $label, $color])
        <div class="rounded-xl bg-white p-5 shadow">
            <p class="text-sm text-gray-500">{{ $label }}</p>
            <p class="mt-1 text-3xl font-bold {{ $color }}">{{ $counts[$key] ?? 0 }}</p>
        </div>
    @endforeach
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">

    {{-- Booking hari ini --}}
    <div class="overflow-hidden rounded-xl bg-white shadow lg:col-span-2">
        <div class="border-b px-5 py-4 font-semibold">Booking Hari Ini</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-3">Jam</th>
                        <th class="px-5 py-3">Customer</th>
                        <th class="px-5 py-3">Layanan</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($todayBookings as $b)
                        <tr>
                            <td class="px-5 py-3 font-medium">{{ substr($b->schedule->jam, 0, 5) }}</td>
                            <td class="px-5 py-3">{{ $b->user->name }}</td>
                            <td class="px-5 py-3">{{ $b->service->nama_layanan }}</td>
                            <td class="px-5 py-3"><x-status-badge :status="$b->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Belum ada booking hari ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Perlu tindakan --}}
    <div class="rounded-xl bg-white shadow">
        <div class="border-b px-5 py-4 font-semibold">Perlu Tindakan</div>
        <ul class="divide-y">
            @foreach ($needAction as $label => $total)
                <li class="flex items-center justify-between px-5 py-4 text-sm">
                    <span>{{ $label }}</span>
                    <span class="rounded-full px-3 py-1 font-semibold {{ $total > 0 ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $total }}
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection