@extends('layouts.admin')

@section('title', 'Detail Booking #' . $booking->id)

@section('content')
<a href="{{ route('admin.bookings.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke daftar</a>

<div class="mt-4 grid gap-6 lg:grid-cols-3">

    {{-- Informasi --}}
    <div class="space-y-6 lg:col-span-2">
        <div class="rounded-xl bg-white p-6 shadow">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold">Informasi Booking</h2>
                <x-status-badge :status="$booking->status" />
            </div>

            @if ($booking->reschedule_diminta)
                <div class="mt-4 rounded-lg bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
                    Customer meminta reschedule. (Fitur penentuan jadwal baru menyusul.)
                </div>
            @endif

            <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-gray-500">Customer</dt><dd class="font-medium">{{ $booking->user->name }}</dd></div>
                <div><dt class="text-gray-500">No. WhatsApp</dt><dd class="font-medium">{{ $booking->user->no_hp ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Tanggal</dt>
                    <dd class="font-medium">{{ \Carbon\Carbon::parse($booking->schedule->tanggal)->format('d M Y') }}</dd></div>
                <div><dt class="text-gray-500">Jam</dt><dd class="font-medium">{{ substr($booking->schedule->jam, 0, 5) }}</dd></div>
                <div><dt class="text-gray-500">Layanan</dt><dd class="font-medium">{{ $booking->service->nama_layanan }}</dd></div>
                <div><dt class="text-gray-500">Jasa dasar</dt>
                    <dd class="font-medium">Rp {{ number_format($booking->service->harga, 0, ',', '.') }}</dd></div>
                <div><dt class="text-gray-500">Motor</dt>
                    <dd class="font-medium">{{ $booking->motor->merek }} {{ $booking->motor->tipe }}</dd></div>
                <div><dt class="text-gray-500">Nomor polisi</dt><dd class="font-medium">{{ $booking->motor->plat_nomor }}</dd></div>
                <div><dt class="text-gray-500">Jarak tempuh</dt>
                    <dd class="font-medium">{{ number_format($booking->jarak_tempuh, 0, ',', '.') }} km</dd></div>
                <div><dt class="text-gray-500">Estimasi selesai</dt>
                    <dd class="font-medium">{{ $booking->estimasi_selesai?->format('d M Y, H:i') ?? '-' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-gray-500">Keluhan</dt>
                    <dd class="font-medium">{{ $booking->keluhan ?: '-' }}</dd></div>
            </dl>
        </div>
    </div>

    {{-- Aksi --}}
    <aside>
        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="font-semibold">Tindakan</h2>

            @if ($booking->status === 'pending')
                <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="text-sm font-medium">Estimasi selesai (opsional)</label>
                        <input type="datetime-local" name="estimasi_selesai"
                               class="mt-1 w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <button class="w-full rounded-lg bg-green-600 py-2.5 font-semibold text-white hover:bg-green-700">
                        Approve
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" class="mt-3"
                      onsubmit="return confirm('Yakin tolak booking ini?')">
                    @csrf
                    @method('PATCH')
                    <button class="w-full rounded-lg border border-red-300 py-2.5 font-semibold text-red-600 hover:bg-red-50">
                        Tolak
                    </button>
                </form>
            @else
                <p class="mt-4 text-sm text-gray-500">
                    Booking berstatus <x-status-badge :status="$booking->status" /> tidak bisa di-approve atau ditolak lagi.
                </p>
            @endif
        </div>
    </aside>
</div>
@endsection