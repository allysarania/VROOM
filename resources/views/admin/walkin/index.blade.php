@extends('layouts.admin')

@section('title', 'Customer Walk-in')

@section('content')
@php
    $input = 'mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-orange-500 focus:ring-orange-500';
@endphp

<form method="POST" action="{{ route('admin.walkin.store') }}" class="space-y-6">
    @csrf

    {{-- 1. Slot hari ini --}}
    <div class="rounded-xl bg-white p-5 shadow">
        <h2 class="font-semibold">1. Pilih slot hari ini ({{ now()->format('d M Y') }})</h2>

        @if ($slots->isEmpty())
            <p class="mt-3 text-sm text-gray-400">
                Belum ada slot untuk hari ini (hari Minggu libur, atau jadwal belum dibuat lewat seeder).
            </p>
        @else
            <div class="mt-4 grid grid-cols-3 gap-2 sm:grid-cols-6">
                @foreach ($slots as $s)
                    @php $penuh = $s->terisi >= $s->kuota; @endphp
                    <label class="{{ $penuh ? 'cursor-not-allowed' : 'cursor-pointer' }}">
                        <input type="radio" name="schedule_id" value="{{ $s->id }}" class="peer sr-only"
                               @disabled($penuh) @checked(old('schedule_id') == $s->id)>
                        <div class="rounded-lg border py-2 text-center text-sm font-semibold peer-checked:border-orange-600 peer-checked:bg-orange-600 peer-checked:text-white
                                    {{ $penuh ? 'border-slate-200 bg-slate-100 text-slate-400' : 'border-slate-200 bg-white' }}">
                            {{ substr($s->jam, 0, 5) }}
                            @if ($penuh)
                                <span class="block text-[10px] font-normal">Penuh</span>
                            @endif
                        </div>
                    </label>
                @endforeach
            </div>
        @endif
        @error('schedule_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- 2. Layanan --}}
    <div class="rounded-xl bg-white p-5 shadow">
        <h2 class="font-semibold">2. Pilih layanan</h2>
        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            @foreach ($services as $service)
                <label class="cursor-pointer">
                    <input type="radio" name="service_id" value="{{ $service->id }}" class="peer sr-only"
                           @checked(old('service_id') == $service->id)>
                    <div class="h-full rounded-xl border border-slate-200 p-4 peer-checked:border-orange-600 peer-checked:bg-orange-50">
                        <p class="font-semibold">{{ $service->nama_layanan }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $service->deskripsi }}</p>
                        <p class="mt-2 font-bold text-orange-600">Rp {{ number_format($service->harga, 0, ',', '.') }}</p>
                    </div>
                </label>
            @endforeach
        </div>
        @error('service_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- 3. Data customer dan motor --}}
    <div class="rounded-xl bg-white p-5 shadow">
        <h2 class="font-semibold">3. Data customer dan motor</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <label class="text-sm font-medium">Nama customer</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="{{ $input }}">
                @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium">Nomor WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="081234567890" class="{{ $input }}">
                @error('no_hp') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium">Merek</label>
                <input type="text" name="merek" value="{{ old('merek') }}" placeholder="Honda" class="{{ $input }}">
                @error('merek') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium">Tipe</label>
                <input type="text" name="tipe" value="{{ old('tipe') }}" placeholder="Beat" class="{{ $input }}">
                @error('tipe') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium">Nomor polisi</label>
                <input type="text" name="plat_nomor" value="{{ old('plat_nomor') }}" placeholder="D 1234 AB" class="{{ $input }}">
                @error('plat_nomor') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium">Jarak tempuh (km)</label>
                <input type="number" name="jarak_tempuh" min="0" value="{{ old('jarak_tempuh') }}" class="{{ $input }}">
                @error('jarak_tempuh') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="text-sm font-medium">Keluhan (opsional)</label>
                <textarea name="keluhan" rows="3" class="{{ $input }}">{{ old('keluhan') }}</textarea>
                @error('keluhan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <button class="mt-5 rounded-lg bg-orange-600 px-6 py-2.5 font-semibold text-white hover:bg-orange-700">
            Catat Walk-in
        </button>
    </div>
</form>

{{-- Daftar walk-in terbaru --}}
<h2 class="mb-3 mt-8 text-lg font-semibold">Walk-in Terbaru</h2>
<div class="overflow-x-auto rounded-xl bg-white shadow">
    <table class="w-full text-left text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-5 py-3">Dicatat</th>
                <th class="px-5 py-3">Customer</th>
                <th class="px-5 py-3">Motor</th>
                <th class="px-5 py-3">Layanan</th>
                <th class="px-5 py-3">Jam</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($walkIns as $b)
                <tr>
                    <td class="px-5 py-3">{{ $b->created_at->format('d M, H:i') }}</td>
                    <td class="px-5 py-3">{{ $b->user->name }}</td>
                    <td class="px-5 py-3">{{ $b->motor->merek }} {{ $b->motor->tipe }}
                        <span class="block text-xs text-gray-400">{{ $b->motor->plat_nomor }}</span></td>
                    <td class="px-5 py-3">{{ $b->service->nama_layanan }}</td>
                    <td class="px-5 py-3">{{ substr($b->schedule->jam, 0, 5) }}</td>
                    <td class="px-5 py-3"><x-status-badge :status="$b->status" /></td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('admin.bookings.show', $b) }}" class="text-blue-600 hover:underline">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-5 py-8 text-center text-gray-400">Belum ada customer walk-in.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection