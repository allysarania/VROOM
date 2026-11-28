@extends('layouts.admin')

@section('title', 'Detail Booking #' . $booking->id)

@section('content')
@php
    $belumLunas = ! $booking->payment || ! $booking->payment->waktu_bayar;
    $editMode   = $booking->status === 'waiting_payment' && $belumLunas && request('edit');
    $bisaUbah   = $booking->status === 'on_progress' || $editMode;
    $input      = 'mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-orange-500 focus:ring-orange-500';
    $rp         = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
@endphp

<a href="{{ route('admin.bookings.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke daftar</a>

<div class="mt-4 grid gap-6 lg:grid-cols-3">

    <div class="space-y-6 lg:col-span-2">

        {{-- Informasi booking --}}
        <div class="rounded-xl bg-white p-6 shadow">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold">Informasi Booking</h2>
                <x-status-badge :status="$booking->status" />
            </div>

            @if ($booking->reschedule_diminta)
                <div class="mt-4 rounded-lg bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
                    Customer mengajukan reschedule. Jadwal yang tampil di bawah adalah jadwal barunya. Periksa, lalu Approve atau Tolak.
                </div>
            @endif

            <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-gray-500">Customer</dt><dd class="font-medium">{{ $booking->user->name }}</dd></div>
                <div><dt class="text-gray-500">No. WhatsApp</dt><dd class="font-medium">{{ $booking->user->no_hp ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Tanggal</dt>
                    <dd class="font-medium">{{ \Carbon\Carbon::parse($booking->schedule->tanggal)->format('d M Y') }}</dd></div>
                <div><dt class="text-gray-500">Jam</dt><dd class="font-medium">{{ substr($booking->schedule->jam, 0, 5) }}</dd></div>
                <div><dt class="text-gray-500">Layanan</dt><dd class="font-medium">{{ $booking->service->nama_layanan }}</dd></div>
                <div><dt class="text-gray-500">Jasa dasar</dt><dd class="font-medium">{{ $rp($booking->jasa_dasar) }}</dd></div>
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

        {{-- Rincian biaya --}}
        @if (in_array($booking->status, ['on_progress', 'waiting_payment', 'complete']))
            <div class="rounded-xl bg-white p-6 shadow">
                <h2 class="font-semibold">Rincian Biaya</h2>

                @if ($editMode)
                    <div class="mt-3 rounded-lg bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
                        ⚠️ Mode edit aktif, rincian biaya sedang diubah. Klik "Simpan perubahan" supaya kuitansi
                        diperbarui dan customer diberi tahu.
                    </div>
                @elseif ($booking->status === 'waiting_payment')
                    <p class="mt-2 text-xs text-gray-400">
                        🔒 Rincian terkunci. Gunakan "Edit rincian biaya" selama customer belum membayar.
                    </p>
                @elseif ($booking->status === 'complete')
                    <p class="mt-2 text-xs text-gray-400">🔒 Transaksi selesai, rincian dikunci.</p>
                @endif

                <table class="mt-4 w-full text-sm">
                    <tbody class="divide-y">
                        <tr>
                            <td class="py-2">Jasa {{ $booking->service->nama_layanan }}</td>
                            <td class="py-2 text-right">{{ $rp($booking->jasa_dasar) }}</td>
                            @if ($bisaUbah) <td class="w-16"></td> @endif
                        </tr>
                        @foreach ($booking->items as $item)
                            <tr>
                                <td class="py-2">{{ $item->keterangan }}</td>
                                <td class="py-2 text-right">{{ $rp($item->biaya) }}</td>
                                @if ($bisaUbah)
                                    <td class="py-2 text-right">
                                        <form method="POST"
                                              action="{{ route('admin.bookings.items.destroy', [$booking, $item]) }}"
                                              onsubmit="return confirm('Hapus item ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-xs text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                        <tr class="font-semibold">
                            <td class="py-3">Total</td>
                            <td class="py-3 text-right text-orange-600">{{ $rp($booking->total_biaya) }}</td>
                            @if ($bisaUbah) <td></td> @endif
                        </tr>
                    </tbody>
                </table>

                @if ($bisaUbah)
                    <form method="POST" action="{{ route('admin.bookings.items.store', $booking) }}"
                          class="mt-4 grid gap-3 border-t pt-4 sm:grid-cols-3">
                        @csrf
                        <div class="sm:col-span-2">
                            <label class="text-sm font-medium">Item / spare part</label>
                            <input type="text" name="keterangan" placeholder="Contoh: Kampas rem depan" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="text-sm font-medium">Biaya (Rp)</label>
                            <input type="number" name="biaya" min="0" placeholder="50000" class="{{ $input }}">
                        </div>
                        <div class="sm:col-span-3">
                            <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                                + Tambah item
                            </button>
                        </div>
                    </form>
                @endif

                @if ($editMode)
                    <div class="mt-4 flex items-center gap-3 border-t pt-4">
                        <form method="POST" action="{{ route('admin.bookings.save-edit', $booking) }}">
                            @csrf
                            @method('PATCH')
                            <button class="rounded-lg bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">
                                Simpan perubahan
                            </button>
                        </form>
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="text-sm text-slate-500 hover:underline">
                            Keluar dari mode edit
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </div>

    {{-- Tindakan --}}
    <aside>
        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="font-semibold">Tindakan</h2>

            {{-- PENDING --}}
            @if ($booking->status === 'pending')
                <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="text-sm font-medium">Estimasi selesai (opsional)</label>
                        <input type="datetime-local" name="estimasi_selesai" class="{{ $input }}">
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
                <form method="POST" action="{{ route('admin.bookings.request-reschedule', $booking) }}"
                      class="mt-5 space-y-3 border-t pt-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="text-sm font-medium">Minta customer reschedule</label>
                        <textarea name="catatan" rows="2" placeholder="Alasan (opsional), contoh: slot ini bentrok"
                                  class="{{ $input }}"></textarea>
                    </div>
                    <button class="w-full rounded-lg border border-yellow-400 py-2.5 font-semibold text-yellow-700 hover:bg-yellow-50">
                        Minta Reschedule
                    </button>
                </form>
                
            {{-- ON PROGRESS --}}
            @elseif ($booking->status === 'on_progress')
                <p class="mt-3 text-sm text-gray-500">
                    Isi rincian biaya di sebelah kiri. Kalau servis sudah selesai, klik tombol di bawah.
                </p>
                <form method="POST" action="{{ route('admin.bookings.finish', $booking) }}" class="mt-4"
                      onsubmit="return confirm('Tandai selesai? Rincian biaya akan dikunci dan customer diminta membayar.')">
                    @csrf
                    @method('PATCH')
                    <button class="w-full rounded-lg bg-green-600 py-2.5 font-semibold text-white hover:bg-green-700">
                        Selesai Dikerjakan
                    </button>
                </form>

            {{-- WAITING PAYMENT --}}
            @elseif ($booking->status === 'waiting_payment')
                @if ($booking->payment)
                    <div class="mt-3 rounded-lg bg-yellow-50 px-3 py-2 text-sm text-yellow-800">
                        Customer mengajukan pembayaran via <b>{{ $booking->payment->metode }}</b>. Menunggu konfirmasimu.
                    </div>
                @else
                    <p class="mt-3 text-sm text-gray-500">
                        Customer belum menekan Bayar. Kalau sudah membayar langsung (misalnya tunai di bengkel),
                        kamu tetap bisa mengonfirmasinya di sini.
                    </p>
                @endif

                <form method="POST" action="{{ route('admin.bookings.confirm-payment', $booking) }}" class="mt-4 space-y-3"
                      onsubmit="return confirm('Konfirmasi pembayaran sudah diterima?')">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="text-sm font-medium">Metode pembayaran</label>
                        <select name="metode" class="{{ $input }}">
                            @foreach (['Tunai', 'Transfer', 'E-Wallet'] as $m)
                                <option value="{{ $m }}" @selected(($booking->payment->metode ?? 'Tunai') === $m)>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="w-full rounded-lg bg-green-600 py-2.5 font-semibold text-white hover:bg-green-700">
                        Konfirmasi Pembayaran
                    </button>
                </form>

                @unless ($editMode)
                    <a href="{{ route('admin.bookings.show', [$booking, 'edit' => 1]) }}"
                       class="mt-3 block w-full rounded-lg border border-slate-300 py-2.5 text-center font-semibold text-slate-600 hover:bg-slate-50">
                        Edit rincian biaya
                    </a>
                @endunless

            {{-- COMPLETE --}}
            @elseif ($booking->status === 'complete')
                <div class="mt-3 rounded-lg bg-green-50 px-3 py-2 text-sm text-green-800">
                    ✅ Lunas. Metode {{ $booking->payment->metode }}, dibayar
                    {{ $booking->payment->waktu_bayar->format('d M Y, H:i') }}.
                    <span class="block text-xs">No. kuitansi: {{ $booking->payment->no_kuitansi }}</span>
                </div>

            @else
                <p class="mt-3 text-sm text-gray-500">
                    Booking berstatus <x-status-badge :status="$booking->status" /> tidak ada tindakan lanjutan.
                </p>
            @endif

            @if (in_array($booking->status, ['waiting_payment', 'complete']))
                <a href="{{ route('booking.receipt', $booking) }}"
                   class="mt-3 block w-full rounded-lg bg-slate-900 py-2.5 text-center font-semibold text-white hover:bg-slate-700">
                    Unduh Kuitansi (PDF)
                </a>
            @endif
        </div>
    </aside>
</div>
@endsection