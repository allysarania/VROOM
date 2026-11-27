<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Vroom Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800" x-data="{ open: false }">
<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside :class="open ? 'block' : 'hidden'"
           class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-slate-200 md:static md:block">
        <div class="flex items-center gap-2 px-6 py-5 text-xl font-bold text-white">
    <img src="{{ asset('images/logo.png') }}" alt="Vroom" class="h-8 w-8">
    Vroom
</div>
        <nav class="space-y-1 px-3 text-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="block rounded-lg px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('admin.bookings.index') }}"
               class="block rounded-lg px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.bookings.*') ? 'bg-slate-800 text-white' : '' }}">
                Booking
            </a>

           <a href="{{ route('admin.walkin.index') }}"
   class="block rounded-lg px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.walkin.*') ? 'bg-slate-800 text-white' : '' }}">
    Customer Walk-in
</a>
<a href="{{ route('admin.services.index') }}"
   class="block rounded-lg px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.services.*') ? 'bg-slate-800 text-white' : '' }}">
    Kelola Layanan
</a>
<a href="{{ route('admin.transactions.index') }}"
   class="block rounded-lg px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.transactions.*') ? 'bg-slate-800 text-white' : '' }}">
    Riwayat Transaksi
</a>
        </nav>
    </aside>

    {{-- Konten --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between bg-white px-4 py-4 shadow-sm sm:px-6">
            <div class="flex items-center gap-3">
                <button @click="open = !open" class="text-2xl md:hidden" aria-label="Menu">☰</button>
                <h1 class="text-lg font-semibold">@yield('title')</h1>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <span class="hidden text-gray-500 sm:inline">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600 hover:underline">Keluar</button>
                </form>
            </div>
        </header>

        <main class="p-4 sm:p-6">
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-green-800">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-red-800">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>