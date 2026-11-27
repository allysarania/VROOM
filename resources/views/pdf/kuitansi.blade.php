@php
    $lunas = $booking->payment && $booking->payment->waktu_bayar;
    $rp    = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kuitansi {{ $booking->payment?->no_kuitansi }}</title>
    <style>
        @page { margin: 26px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        table { width: 100%; border-collapse: collapse; }
        .judul { font-size: 18px; font-weight: bold; color: #ea580c; }
        .muted { color: #64748b; }
        .kanan { text-align: right; }
        .badge { display: inline-block; padding: 4px 10px; font-weight: bold; font-size: 10px; border-radius: 4px; }
        .lunas { background: #dcfce7; color: #166534; }
        .belum { background: #ffedd5; color: #9a3412; }
        .info td { padding: 3px 0; vertical-align: top; }
        .rincian th { background: #f1f5f9; text-align: left; padding: 6px; border-bottom: 1px solid #cbd5e1; }
        .rincian td { padding: 6px; border-bottom: 1px solid #e2e8f0; }
        .total td { font-weight: bold; font-size: 12px; border-top: 2px solid #1e293b; border-bottom: none; }
        hr { border: 0; border-top: 1px solid #e2e8f0; margin: 12px 0; }
    </style>
</head>
<body>

    <table>
        <tr>
            <td style="width: 55%;">
                @if (file_exists(public_path('images/logo.png')))
                    <img src="{{ public_path('images/logo.png') }}" width="34" style="vertical-align: middle;">
                @endif
                <span class="judul">&nbsp;Vroom</span>
                <div class="muted" style="margin-top: 4px;">Booking Servis Motor Online</div>
            </td>
            <td class="kanan">
                <div style="font-size: 14px; font-weight: bold;">KUITANSI</div>
                <div>No: {{ $booking->payment?->no_kuitansi ?? '(terbit setelah pembayaran dikonfirmasi)' }}</div>
                <div class="muted">Dicetak: {{ now()->format('d M Y, H:i') }}</div>
                <div style="margin-top: 6px;">
                    <span class="badge {{ $lunas ? 'lunas' : 'belum' }}">{{ $lunas ? 'LUNAS' : 'BELUM LUNAS' }}</span>
                </div>
            </td>
        </tr>
    </table>

    <hr>

    <table class="info">
        <tr>
            <td style="width: 18%;" class="muted">Customer</td><td style="width: 32%;">{{ $booking->user->name }}</td>
            <td style="width: 18%;" class="muted">Motor</td><td>{{ $booking->motor->merek }} {{ $booking->motor->tipe }}</td>
        </tr>
        <tr>
            <td class="muted">No. WhatsApp</td><td>{{ $booking->user->no_hp ?? '-' }}</td>
            <td class="muted">Nomor polisi</td><td>{{ $booking->motor->plat_nomor }}</td>
        </tr>
        <tr>
            <td class="muted">Layanan</td><td>{{ $booking->service->nama_layanan }}</td>
            <td class="muted">Jadwal servis</td>
            <td>{{ \Carbon\Carbon::parse($booking->schedule->tanggal)->format('d M Y') }}, {{ substr($booking->schedule->jam, 0, 5) }}</td>
        </tr>
    </table>

    <hr>

    <table class="rincian">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th class="kanan" style="width: 30%;">Biaya</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Jasa {{ $booking->service->nama_layanan }}</td>
                <td class="kanan">{{ $rp($booking->jasa_dasar) }}</td>
            </tr>
            @foreach ($booking->items as $item)
                <tr>
                    <td>{{ $item->keterangan }}</td>
                    <td class="kanan">{{ $rp($item->biaya) }}</td>
                </tr>
            @endforeach
            <tr class="total">
                <td>TOTAL</td>
                <td class="kanan">{{ $rp($booking->total_biaya) }}</td>
            </tr>
        </tbody>
    </table>

    <hr>

    <table class="info">
        <tr>
            <td style="width: 25%;" class="muted">Metode pembayaran</td>
            <td>{{ $booking->payment?->metode ?? '-' }}</td>
        </tr>
        <tr>
            <td class="muted">Waktu pembayaran</td>
            <td>{{ $lunas ? $booking->payment->waktu_bayar->format('d M Y, H:i') : '-' }}</td>
        </tr>
    </table>

    <p class="muted" style="margin-top: 24px; font-size: 9px;">
        Kuitansi ini dibuat otomatis oleh sistem Vroom dan sah sebagai bukti transaksi
        {{ $lunas ? '' : 'setelah pembayaran dikonfirmasi admin' }}.
    </p>

</body>
</html>