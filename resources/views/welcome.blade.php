<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vroom - Booking Servis Motor Online</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 antialiased">

    {{-- Navbar --}}
    <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
           <a href="/" class="flex items-center gap-2 text-xl font-extrabold text-slate-900">
    <img src="{{ asset('images/logo.png') }}" alt="Vroom" class="h-8 w-8">
    Vroom
</a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
                <a href="#cara-kerja" class="hover:text-orange-600">Cara Kerja</a>
                <a href="#layanan" class="hover:text-orange-600">Layanan</a>
                <a href="#keunggulan" class="hover:text-orange-600">Keunggulan</a>
            </nav>

            <div class="flex items-center gap-2 text-sm font-semibold">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="rounded-lg bg-orange-600 px-4 py-2 text-white hover:bg-orange-700">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 text-slate-700 hover:text-orange-600">Masuk</a>
                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-orange-600 px-4 py-2 text-white hover:bg-orange-700">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero --}}
    <section class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-16 md:grid-cols-2 md:py-24">
            <div>
                <span class="rounded-full bg-orange-500/20 px-3 py-1 text-xs font-semibold text-orange-300">
                    Booking servis tanpa antre
                </span>
                <h1 class="mt-4 text-4xl font-extrabold leading-tight md:text-5xl">
                    Servis motor jadi <span class="text-orange-400">pasti</span> dan <span class="text-orange-400">transparan</span>
                </h1>
                <p class="mt-4 max-w-lg text-slate-300">
                    Pilih tanggal dan jam, pantau status pengerjaan, dan lihat rincian biaya lewat kuitansi digital.
                    Semua dari browser, tanpa perlu instal aplikasi.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ auth()->check() ? route('dashboard') : route('register') }}"
                       class="rounded-lg bg-orange-600 px-6 py-3 font-semibold text-white hover:bg-orange-700">
                        Booking Sekarang
                    </a>
                    <a href="#cara-kerja"
                       class="rounded-lg border border-slate-600 px-6 py-3 font-semibold text-slate-200 hover:bg-slate-800">
                        Lihat Cara Kerja
                    </a>
                </div>
            </div>

            {{-- Kartu info jam operasional --}}
            <div class="rounded-2xl bg-white p-6 text-slate-800 shadow-xl">
                <p class="text-sm font-semibold text-slate-500">Jam servis tersedia</p>
                <div class="mt-3 grid grid-cols-3 gap-2 text-center text-sm font-semibold">
                    @foreach (['09:00', '10:00', '11:00', '13:00', '14:00', '15:00'] as $jam)
                        <div class="rounded-lg bg-orange-50 py-2 text-orange-700">{{ $jam }}</div>
                    @endforeach
                </div>
                <ul class="mt-4 space-y-1 text-sm text-slate-500">
                    <li>• Satu slot = satu motor, tidak ada bentrok</li>
                    <li>• Istirahat (ishoma) pukul 12:00</li>
                    <li>• Hari Minggu bengkel libur</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Cara kerja --}}
    <section id="cara-kerja" class="mx-auto max-w-6xl px-4 py-16">
        <h2 class="text-center text-3xl font-bold">Cara Kerja</h2>
        <p class="mt-2 text-center text-slate-500">Empat status yang bisa kamu pantau kapan saja.</p>

        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $steps = [
                    ['1', 'Pending',         'Kamu memilih tanggal, jam, dan layanan. Booking menunggu persetujuan admin.', 'bg-yellow-100 text-yellow-800'],
                    ['2', 'On Progress',     'Booking disetujui dan motormu sedang dikerjakan.',                            'bg-blue-100 text-blue-800'],
                    ['3', 'Waiting Payment', 'Servis selesai. Cek kuitansi digital lalu lakukan pembayaran.',                'bg-orange-100 text-orange-800'],
                    ['4', 'Complete',        'Pembayaran dikonfirmasi dan kuitansi tersimpan sebagai bukti.',                'bg-green-100 text-green-800'],
                ];
            @endphp

            @foreach ($steps as [$no, $judul, $desk, $warna])
                <div class="rounded-xl border border-slate-200 p-5">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold {{ $warna }}">{{ $no }}</span>
                    <h3 class="mt-3 font-semibold">{{ $judul }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ $desk }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Layanan (dari database) --}}
    <section id="layanan" class="bg-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="text-center text-3xl font-bold">Layanan Kami</h2>
            <p class="mt-2 text-center text-slate-500">Harga di bawah adalah jasa dasar. Biaya spare part dicatat sesuai pengerjaan.</p>

            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @forelse ($services as $service)
                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold">{{ $service->nama_layanan }}</h3>
                        <p class="mt-2 min-h-[3rem] text-sm text-slate-500">{{ $service->deskripsi }}</p>
                        <p class="mt-4 text-2xl font-bold text-orange-600">
                            Rp {{ number_format($service->harga, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-slate-400">jasa dasar</p>
                    </div>
                @empty
                    <p class="col-span-3 text-center text-slate-400">Layanan belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Keunggulan --}}
    <section id="keunggulan" class="mx-auto max-w-6xl px-4 py-16">
        <h2 class="text-center text-3xl font-bold">Kenapa Vroom?</h2>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $fitur = [
                    ['📅', 'Kepastian Jadwal',   'Slot tanggal dan jam jelas, mengurangi antrean dan bentrok.'],
                    ['🧾', 'Biaya Transparan',   'Rincian biaya tercatat di kuitansi digital, termasuk perubahannya.'],
                    ['🔔', 'Notifikasi WhatsApp', 'Info booking, persetujuan, dan perubahan jadwal dikirim otomatis.'],
                    ['📱', 'Mudah Diakses',       'Berbasis web dan responsif, nyaman dibuka di komputer maupun ponsel.'],
                ];
            @endphp

            @foreach ($fitur as [$ikon, $judul, $desk])
                <div class="rounded-xl border border-slate-200 p-5">
                    <div class="text-3xl">{{ $ikon }}</div>
                    <h3 class="mt-3 font-semibold">{{ $judul }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ $desk }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Ajakan akhir --}}
    <section class="bg-orange-600">
        <div class="mx-auto max-w-6xl px-4 py-12 text-center text-white">
            <h2 class="text-2xl font-bold md:text-3xl">Siap servis tanpa antre?</h2>
            <p class="mt-2 text-orange-100">Buat akun gratis dan booking jadwal pertamamu.</p>
            <a href="{{ auth()->check() ? route('dashboard') : route('register') }}"
               class="mt-6 inline-block rounded-lg bg-white px-6 py-3 font-semibold text-orange-700 hover:bg-orange-50">
                Mulai Sekarang
            </a>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-slate-900 py-8 text-center text-sm text-slate-400">
        <p class="flex items-center justify-center gap-2 font-semibold text-slate-200">
    <img src="{{ asset('images/logo.png') }}" alt="Vroom" class="h-6 w-6">
    Vroom
</p>
        <p class="mt-1">Aplikasi Booking Servis Motor Berbasis Web dengan Sistem Approval Jadwal</p>
        <p class="mt-3">&copy; {{ date('Y') }} Kelompok 7 - Telkom University</p>
    </footer>

</body>
</html>