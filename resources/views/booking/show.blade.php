@extends('layouts.customer')

@section('title', 'Detail Booking')

@section('content')
@php
    $steps = [
        'pending'         => 'Pending',
        'on_progress'     => 'On Progress',
        'waiting_payment' => 'Waiting Payment',
        'complete'        => 'Complete',
    ];
    $ket = [
        'pending'         => 'Menunggu persetujuan admin.',
        'on_progress'     => 'Booking disetujui, motormu sedang dikerjakan.',
        'waiting_payment' => 'Servis selesai. Silakan lakukan pembayaran.',
        'complete'        => 'Pembayaran dikonfirmasi. Terima kasih!',
    ];
    $index = array_search($booking->status, array_keys($steps));
    $rp    = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
@endphp

<section class="mx-auto max-w-4xl px-4 py-10">
    <a href="{{ route('dashboard') }}#riwayat" class="text-sm text-orange-600 hover:underline">&larr; Kembali ke Booking Saya</a>

    @if ($errors->any())
        <div class="mt-4 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
    @endif

    {{-- Stepper status --}}
    <div class="mt-4 rounded-xl bg-white p-6 shadow">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold">Booking #{{ $booking->id }}</h1>
            <x-status-badge :status="$booking->status" />
        </div>

        @if ($index === false)
            <p class="mt-4 text-sm text-slate-500">
                Booking ini {{ $booking->status === 'rejected' ? 'ditolak oleh admin' : 'dibatalkan' }}.
            </p>
        @else
            <ol class="mt-6 grid grid-cols-4 gap-2 text-center">
                @foreach ($steps as $key => $label)
                    @php
                        $i = $loop->index;
                        $tercapai = $i <= $index;
                        $selesai = $i < $index || $booking->status === 'complete';
                    @endphp
                    <li>
                        <span class="mx-auto flex h-9 w-9 items-center justify-center rounded-full text-sm font-bold {{ $tercapai ? 'bg-orange-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                            {{ $selesai ? '✓' : $i + 1 }}
                        </span>
                        <p class="mt-2 text-xs font-semibold {{ $tercapai ? 'text-slate-800' : 'text-slate-400' }}">{{ $label }}</p>
                    </li>
                @endforeach
            </ol>
            <p class="mt-5 rounded-lg bg-orange-50 px-4 py-3 text-sm text-orange-800">{{ $ket[$booking->status] }}</p>
        @endif
    </div>

    {{-- Info booking --}}
    <div class="mt-6 rounded-xl bg-white p-6 shadow">
        <h2 class="font-semibold">Informasi Booking</h2>
        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
            <div><dt class="text-slate-500">Jadwal</dt>
                <dd class="font-medium">{{ \Carbon\Carbon::parse($booking->schedule->tanggal)->format('d M Y') }}, {{ substr($booking->schedule->jam, 0, 5) }}</dd></div>
            <div><dt class="text-slate-500">Layanan</dt><dd class="font-medium">{{ $booking->service->nama_layanan }}</dd></div>
            <div><dt class="text-slate-500">Motor</dt>
                <dd class="font-medium">{{ $booking->motor->merek }} {{ $booking->motor->tipe }} ({{ $booking->motor->plat_nomor }})</dd></div>
            <div><dt class="text-slate-500">Estimasi selesai</dt>
                <dd class="font-medium">{{ $booking->estimasi_selesai?->format('d M Y, H:i') ?? '-' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-slate-500">Keluhan</dt>
                <dd class="font-medium">{{ $booking->keluhan ?: '-' }}</dd></div>
        </dl>
    </div>

        {{-- Ubah atau batalkan (hanya saat Pending) --}}
    @if ($booking->status === 'pending')
        <div class="mt-6 rounded-xl bg-white p-6 shadow">
            <h2 class="font-semibold">Ubah atau Batalkan</h2>
            <p class="mt-1 text-sm text-slate-500">
                Selama masih Pending, kamu bisa mengganti jadwal atau membatalkan booking.
                Setelah disetujui admin, keduanya tidak tersedia lagi.
            </p>

            @if ($booking->reschedule_diminta)
                <div class="mt-3 rounded-lg bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
                    Pengajuan reschedule sudah dikirim. Menunggu persetujuan admin.
                </div>
            @endif

            <div class="mt-4 flex flex-wrap gap-3">
                <a href="{{ route('booking.reschedule', $booking) }}"
                   class="rounded-lg border border-orange-600 px-5 py-2.5 text-sm font-semibold text-orange-600 hover:bg-orange-50">
                    Ajukan Reschedule
                </a>

                <form method="POST" action="{{ route('booking.cancel', $booking) }}"
                      onsubmit="return confirm('Yakin batalkan booking ini?')">
                    @csrf
                    @method('PATCH')
                    <button class="rounded-lg border border-red-300 px-5 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">
                        Batalkan Booking
                    </button>
                </form>
            </div>
        </div>
    @endif

    {{-- Rincian biaya + kuitansi --}}
    @if (in_array($booking->status, ['waiting_payment', 'complete']))
        <div class="mt-6 rounded-xl bg-white p-6 shadow">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-semibold">Rincian Biaya</h2>
                <a href="{{ route('booking.receipt', $booking) }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    ⬇ Unduh Kuitansi (PDF)
                </a>
            </div>

            <table class="mt-4 w-full text-sm">
                <tbody class="divide-y">
                    <tr>
                        <td class="py-2">Jasa {{ $booking->service->nama_layanan }}</td>
                        <td class="py-2 text-right">{{ $rp($booking->jasa_dasar) }}</td>
                    </tr>
                    @foreach ($booking->items as $item)
                        <tr>
                            <td class="py-2">{{ $item->keterangan }}</td>
                            <td class="py-2 text-right">{{ $rp($item->biaya) }}</td>
                        </tr>
                    @endforeach
                    <tr class="font-semibold">
                        <td class="py-3">Total</td>
                        <td class="py-3 text-right text-orange-600">{{ $rp($booking->total_biaya) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endif

    {{-- Pembayaran --}}
    @if ($booking->status === 'waiting_payment')
        <div class="mt-6 rounded-xl bg-white p-6 shadow">
            <h2 class="font-semibold">Pembayaran</h2>

            @if ($booking->payment)
                <div class="mt-3 rounded-lg bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
                    Pembayaran via <b>{{ $booking->payment->metode }}</b> sudah kamu ajukan. Menunggu konfirmasi admin.
                </div>
            @else
                <form method="POST" action="{{ route('booking.pay', $booking) }}" class="mt-4"
                      x-data="{ metode: '{{ old('metode') }}' }">
                    @csrf
                    <p class="text-sm text-slate-500">Total yang harus dibayar: <b>{{ $rp($booking->total_biaya) }}</b></p>

                    <div class="mt-4 grid gap-3 sm:grid-cols-3">
                        @foreach (['Tunai' => 'Bayar langsung di bengkel', 'Transfer' => 'Transfer bank', 'E-Wallet' => 'GoPay, OVO, DANA, dll.'] as $m => $deskripsi)
                            <label class="cursor-pointer">
                                <input type="radio" name="metode" value="{{ $m }}" x-model="metode" class="peer sr-only">
                                <div class="h-full rounded-xl border border-slate-200 p-4 peer-checked:border-orange-600 peer-checked:bg-orange-50">
                                    <p class="font-semibold">{{ $m }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $deskripsi }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    {{-- Ganti info rekening di bawah sesuai bengkel --}}
                    <div x-show="metode === 'Transfer'" class="mt-3 rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-600">
                        Transfer ke <b>BCA 1234567890 a.n. Bengkel Vroom</b> (contoh, ganti dengan rekening bengkel).
                        Setelah transfer, klik Bayar lalu tunjukkan bukti transfer ke admin.
                    </div>
                    <div x-show="metode === 'E-Wallet'" class="mt-3 rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-600">
                        Kirim ke <b>0812-0000-0000</b> (contoh, ganti dengan nomor e-wallet bengkel).
                        Setelah membayar, klik Bayar lalu tunjukkan bukti ke admin.
                    </div>

                    <button type="submit" :disabled="!metode"
                            class="mt-5 rounded-lg bg-orange-600 px-8 py-3 font-semibold text-white hover:bg-orange-700 disabled:cursor-not-allowed disabled:opacity-50">
                        Bayar
                    </button>
                </form>
            @endif
        </div>
    @endif

    @if ($booking->status === 'complete' && $booking->payment)
        <div class="mt-6 rounded-xl bg-green-50 p-6 text-sm text-green-800 shadow">
            ✅ <b>Lunas.</b> Dibayar {{ $booking->payment->waktu_bayar->format('d M Y, H:i') }}
            via {{ $booking->payment->metode }}.
            <span class="block text-xs">No. kuitansi: {{ $booking->payment->no_kuitansi }}</span>
        </div>
    @endif
</section>
@endsection