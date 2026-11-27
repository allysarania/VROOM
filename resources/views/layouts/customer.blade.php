<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Vroom') - Vroom</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
          <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-xl font-extrabold text-slate-900">
    <img src="{{ asset('images/logo.png') }}" alt="Vroom" class="h-8 w-8">
    Vroom
</a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
                <a href="{{ route('dashboard') }}#booking" class="hover:text-orange-600">Booking</a>
                <a href="{{ route('dashboard') }}#riwayat" class="hover:text-orange-600">Booking Saya</a>
            </nav>

            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('profile.edit') }}" class="hidden text-slate-600 hover:text-orange-600 sm:inline">
                    {{ auth()->user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="font-semibold text-red-600 hover:underline">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    @if (session('success'))
        <div class="mx-auto mt-4 max-w-6xl px-4">
            <div class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        </div>
    @endif

    @yield('content')

    <footer class="bg-slate-900 py-6 text-center text-sm text-slate-400">
        &copy; {{ date('Y') }} Vroom - Kelompok 7, Universitas Telkom
    </footer>
</body>
</html>