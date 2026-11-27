@extends('layouts.customer')

@section('title', 'Booking Servis')

@section('content')
@php
    $input = 'mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-orange-500 focus:ring-orange-500';
@endphp

{{-- Hero --}}
<section class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white">
    <div class="mx-auto max-w-6xl px-4 py-12">
        <p class="text-sm text-orange-300">Halo, {{ auth()->user()->name }} 👋</p>
        <h1 class="mt-2 text-3xl font-extrabold md:text-4xl">Mau servis motor kapan?</h1>
        <p class="mt-2 max-w-xl text-slate-300">
            Pilih jadwal, layanan, dan isi data motormu. Admin akan mengonfirmasi bookingmu.
        </p>
    </div>
</section>

{{-- Form booking --}}
<section id="booking" class="mx-auto max-w-6xl px-4 py-10">
    <form method="POST" action="{{ route('booking.store') }}" class="grid gap-6 lg:grid-cols-3"
          x-data="{
              slots: {{ \Illuminate\Support\Js::from($slots) }},
              services: {{ \Illuminate\Support\Js::from($services->mapWithKeys(fn ($s) => [$s->id => ['nama' => $s->nama_layanan, 'harga' => $s->harga]])) }},
              tanggal: '{{ old('tanggal') }}',
              scheduleId: '{{ old('schedule_id') }}',
              serviceId: '{{ old('service_id') }}',
              keluhan: {{ \Illuminate\Support\Js::from(old('keluhan', '')) }},
              get jamList() { return this.slots[this.tanggal] ?? []; },
              get jamDipilih() { const s = this.jamList.find(j => j.id == this.scheduleId); return s ? s.jam : '-'; },
              get tanggalLabel() {
                  return this.tanggal
                      ? new Date(this.tanggal + 'T00:00:00').toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
                      : '-';
              },
              get layanan() { return this.services[this.serviceId] ?? null; },
              rupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
          }">
        @csrf

        <div class="space-y-6 lg:col-span-2">

            {{-- 1. Tanggal --}}
            <div class="rounded-xl bg-white p-5 shadow">
                <h2 class="font-semibold">1. Pilih tanggal</h2>
                <div class="mt-4 flex gap-2 overflow-x-auto pb-2">
                    @foreach ($hari as $h)
                        <button type="button"
                                @disabled(! $h['tersedia'])
                                @click="tanggal = '{{ $h['tanggal'] }}'; scheduleId = ''"
                                :class="tanggal === '{{ $h['tanggal'] }}' ? 'border-orange-600 bg-orange-600 text-white' : 'border-slate-200 bg-white'"
                                class="min-w-[4.5rem] shrink-0 rounded-xl border px-3 py-2 text-center disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400">
                            <span class="block text-xs">{{ $h['hari'] }}</span>
                            <span class="block text-xl font-bold">{{ $h['tgl'] }}</span>
                            <span class="block text-xs">{{ $h['ket'] ?: $h['bulan'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- 2. Jam --}}
            <div class="rounded-xl bg-white p-5 shadow">
                <h2 class="font-semibold">2. Pilih jam</h2>
                <p x-show="!tanggal" class="mt-3 text-sm text-slate-400">Pilih tanggal dulu.</p>

                <div x-show="tanggal" class="mt-4 grid grid-cols-3 gap-2 sm:grid-cols-6">
                    <template x-for="j in jamList" :key="j.id">
                        <button type="button" :disabled="j.nonaktif" @click="scheduleId = j.id"
                                :class="scheduleId == j.id ? 'border-orange-600 bg-orange-600 text-white' : 'border-slate-200 bg-white'"
                                class="rounded-lg border py-2 text-sm font-semibold disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400">
                            <span x-text="j.jam"></span>
                            <span x-show="j.nonaktif" class="block text-[10px] font-normal" x-text="j.lewat ? 'Lewat' : 'Penuh'"></span>
                        </button>
                    </template>
                </div>
                <p class="mt-3 text-xs text-slate-400">Satu slot untuk satu motor. Pukul 12:00 istirahat (ishoma).</p>

                <input type="hidden" name="schedule_id" :value="scheduleId">
                <input type="hidden" name="tanggal" :value="tanggal">
                @error('schedule_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- 3. Layanan --}}
            <div class="rounded-xl bg-white p-5 shadow">
                <h2 class="font-semibold">3. Pilih layanan</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-3">
                    @forelse ($services as $service)
                        <label class="cursor-pointer">
                            <input type="radio" name="service_id" value="{{ $service->id }}" x-model="serviceId" class="peer sr-only">
                            <div class="h-full rounded-xl border border-slate-200 p-4 peer-checked:border-orange-600 peer-checked:bg-orange-50">
                                <p class="font-semibold">{{ $service->nama_layanan }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $service->deskripsi }}</p>
                                <p class="mt-2 font-bold text-orange-600">Rp {{ number_format($service->harga, 0, ',', '.') }}</p>
                                <p class="text-[10px] text-slate-400">jasa dasar</p>
                            </div>
                        </label>
                    @empty
                        <p class="text-sm text-slate-400">Layanan belum tersedia.</p>
                    @endforelse
                </div>
                @error('service_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- 4. Data motor --}}
            <div class="rounded-xl bg-white p-5 shadow">
                <h2 class="font-semibold">4. Data motor dan keluhan</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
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
                        <input type="number" name="jarak_tempuh" value="{{ old('jarak_tempuh') }}" min="0" placeholder="12000" class="{{ $input }}">
                        @error('jarak_tempuh') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="text-sm font-medium">Nomor WhatsApp</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', auth()->user()->no_hp) }}" placeholder="081234567890" class="{{ $input }}">
                        @error('no_hp') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="text-sm font-medium">Keluhan (opsional)</label>
                        <textarea name="keluhan" rows="3" x-model="keluhan" placeholder="Contoh: rem depan terasa berat" class="{{ $input }}"></textarea>
                        @error('keluhan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan --}}
        <aside>
            <div class="sticky top-20 rounded-xl bg-white p-5 shadow">
                <h2 class="font-semibold">Ringkasan Booking</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-slate-500">Tanggal</dt>
                        <dd class="font-medium" x-text="tanggalLabel"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Jam</dt>
                        <dd class="font-medium" x-text="jamDipilih"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Layanan</dt>
                        <dd class="font-medium" x-text="layanan ? layanan.nama : '-'"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Jasa dasar</dt>
                        <dd class="font-medium" x-text="layanan ? rupiah(layanan.harga) : '-'"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Keluhan</dt>
                        <dd class="font-medium" x-text="keluhan || '-'"></dd>
                    </div>
                </dl>

                <p class="mt-4 text-xs text-slate-400">
                    Biaya spare part (kalau ada) dicatat admin saat pengerjaan dan tampil di kuitansi.
                </p>

                <button type="submit" :disabled="!scheduleId || !serviceId"
                        class="mt-5 w-full rounded-lg bg-orange-600 py-3 font-semibold text-white hover:bg-orange-700 disabled:cursor-not-allowed disabled:opacity-50">
                    Booking
                </button>
            </div>
        </aside>
    </form>
</section>

{{-- Booking saya --}}
{{-- Booking saya --}}
<section id="riwayat" class="mx-auto max-w-6xl px-4 pb-16">
    <h2 class="text-2xl font-bold">Booking Saya</h2>

    <div class="mt-4 overflow-x-auto rounded-xl bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-5 py-3">Jadwal</th>
                    <th class="px-5 py-3">Layanan</th>
                    <th class="px-5 py-3">Motor</th>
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
                        <td class="px-5 py-3">{{ $b->service->nama_layanan }}</td>
                        <td class="px-5 py-3">{{ $b->motor->merek }} {{ $b->motor->tipe }} ({{ $b->motor->plat_nomor }})</td>
                        <td class="px-5 py-3"><x-status-badge :status="$b->status" /></td>
                        <td class="px-5 py-3 text-right">
                            @if ($b->status === 'waiting_payment')
                                <a href="{{ route('booking.show', $b) }}"
                                   class="rounded-lg bg-orange-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-orange-700">Bayar</a>
                            @else
                                <a href="{{ route('booking.show', $b) }}" class="text-orange-600 hover:underline">Detail</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection