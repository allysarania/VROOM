@extends('layouts.admin')

@section('title', 'Kelola Layanan')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-gray-500">Harga di sini adalah jasa dasar. Biaya spare part dicatat per booking.</p>
    <a href="{{ route('admin.services.create') }}"
       class="rounded-lg bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">+ Tambah Layanan</a>
</div>

<div class="overflow-x-auto rounded-xl bg-white shadow">
    <table class="w-full text-left text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-5 py-3">Nama</th>
                <th class="px-5 py-3">Deskripsi</th>
                <th class="px-5 py-3">Jasa dasar</th>
                <th class="px-5 py-3">Dipakai</th>
                <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($services as $s)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $s->nama_layanan }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $s->deskripsi ?: '-' }}</td>
                    <td class="px-5 py-3">Rp {{ number_format($s->harga, 0, ',', '.') }}</td>
                    <td class="px-5 py-3">{{ $s->bookings_count }}x</td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('admin.services.edit', $s) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.services.destroy', $s) }}" class="inline"
                              onsubmit="return confirm('Yakin hapus layanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="ml-3 text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada layanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection