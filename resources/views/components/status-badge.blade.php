@props(['status'])

@php
    $classes = match ($status) {
        'pending'         => 'bg-yellow-100 text-yellow-800',
        'on_progress'     => 'bg-blue-100 text-blue-800',
        'waiting_payment' => 'bg-orange-100 text-orange-800',
        'complete'        => 'bg-green-100 text-green-800',
        'rejected'        => 'bg-red-100 text-red-800',
        'cancelled'       => 'bg-gray-200 text-gray-700',
        default           => 'bg-gray-100 text-gray-800',
    };
    $label = match ($status) {
        'pending'         => 'Pending',
        'on_progress'     => 'On Progress',
        'waiting_payment' => 'Waiting Payment',
        'complete'        => 'Complete',
        'rejected'        => 'Ditolak',
        'cancelled'       => 'Dibatalkan',
        default           => ucfirst($status),
    };
@endphp

<span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $classes }}">{{ $label }}</span>