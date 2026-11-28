@extends('layouts.customer')

@section('title', 'Ajukan Reschedule')

@section('content')
<section class="mx-auto max-w-4xl px-4 py-10">
    <a href="{{ route('booking.show', $booking) }}" class="text-sm text-orange-600 hover:underline">&larr; Kembali ke detail booking</a>

    <h1 class="mt-4 text-2xl font-bold">Ajukan Reschedule</h1>
    <p class="mt-1 text-sm text-slate-500">
        Jadwal saat ini:
        <b>{{ \Carbon\Carbon::parse($booking->schedule->tanggal)->format('d M Y') }}, {{ substr($booking->schedule->jam, 0, 5) }}</b>
        ({{ $booking->service->nama_layanan }}). Bookingmu tetap Pending sampai admin menyetujui jadwal barunya.
    </p>

    @if ($errors->any())
        <div class="mt-4 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('booking.reschedule.update', $booking) }}" class="mt-6 space-y-6"
          x-data="{
              slots: {{ \Illuminate\Support\Js::from($slots) }},
              saatIni: {{ $booking->schedule_id }},
              tanggal: '',
              scheduleId: '',
              get jamList() { return this.slots[this.tanggal] ?? []; },
              get jamDipilih() { const s = this.jamList.find(j => j.id == this.scheduleId); return s ? s.jam : '-'; },
              get tanggalLabel() {
                  return this.tanggal
                      ? new Date(this.tanggal + 'T00:00:00').toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
                      : '-';
              }
          }">
        @csrf
        @method('PATCH')

        {{-- Tanggal --}}
        <div class="rounded-xl bg-white p-5 shadow">
            <h2 class="font-semibold">1. Pilih tanggal baru</h2>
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

        {{-- Jam --}}
        <div class="rounded-xl bg-white p-5 shadow">
            <h2 class="font-semibold">2. Pilih jam baru</h2>
            <p x-show="!tanggal" class="mt-3 text-sm text-slate-400">Pilih tanggal dulu.</p>

            <div x-show="tanggal" class="mt-4 grid grid-cols-3 gap-2 sm:grid-cols-6">
                <template x-for="j in jamList" :key="j.id">
                    <button type="button" :disabled="j.nonaktif || j.id == saatIni" @click="scheduleId = j.id"
                            :class="scheduleId == j.id ? 'border-orange-600 bg-orange-600 text-white' : 'border-slate-200 bg-white'"
                            class="rounded-lg border py-2 text-sm font-semibold disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400">
                        <span x-text="j.jam"></span>
                        <span x-show="j.nonaktif || j.id == saatIni" class="block text-[10px] font-normal"
                              x-text="j.id == saatIni ? 'Saat ini' : (j.lewat ? 'Lewat' : 'Penuh')"></span>
                    </button>
                </template>
            </div>

            <input type="hidden" name="schedule_id" :value="scheduleId">
        </div>

        {{-- Ringkasan + kirim --}}
        <div class="rounded-xl bg-white p-5 shadow">
            <p class="text-sm text-slate-500">Jadwal baru yang kamu pilih:</p>
            <p class="mt-1 font-semibold"><span x-text="tanggalLabel"></span>, pukul <span x-text="jamDipilih"></span></p>

            <div class="mt-5 flex gap-3">
                <button type="submit" :disabled="!scheduleId"
                        class="rounded-lg bg-orange-600 px-6 py-2.5 font-semibold text-white hover:bg-orange-700 disabled:cursor-not-allowed disabled:opacity-50">
                    Kirim Pengajuan
                </button>
                <a href="{{ route('booking.show', $booking) }}"
                   class="rounded-lg border border-slate-300 px-6 py-2.5 font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
            </div>
        </div>
    </form>
</section>
@endsection