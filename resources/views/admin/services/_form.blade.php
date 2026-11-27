@php
    $input = 'mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-orange-500 focus:ring-orange-500';
@endphp

<div class="space-y-4">
    <div>
        <label class="text-sm font-medium">Nama layanan</label>
        <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $service->nama_layanan ?? '') }}"
               placeholder="Contoh: Ganti Oli" class="{{ $input }}">
        @error('nama_layanan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium">Harga jasa dasar (Rp)</label>
        <input type="number" name="harga" min="0" value="{{ old('harga', $service->harga ?? '') }}"
               placeholder="30000" class="{{ $input }}">
        <p class="mt-1 text-xs text-gray-400">Harga spare part tidak diisi di sini, karena dicatat per booking.</p>
        @error('harga') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium">Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="{{ $input }}">{{ old('deskripsi', $service->deskripsi ?? '') }}</textarea>
        @error('deskripsi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-2 pt-2">
        <button class="rounded-lg bg-orange-600 px-5 py-2.5 font-semibold text-white hover:bg-orange-700">Simpan</button>
        <a href="{{ route('admin.services.index') }}"
           class="rounded-lg border border-slate-300 px-5 py-2.5 font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
    </div>
</div>