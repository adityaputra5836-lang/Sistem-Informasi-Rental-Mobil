@php
    $input = 'mt-1 w-full rounded-xl border bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2';
    $ok    = 'border-slate-200 focus:border-amber-400 focus:ring-amber-200';
    $bad   = 'border-red-400 focus:border-red-400 focus:ring-red-200';
@endphp

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
  <div class="sm:col-span-2">
    <label for="nama_paket" class="text-sm font-medium">Nama Paket</label>
    <input type="text" id="nama_paket" name="nama_paket"
           value="{{ old('nama_paket', $paket->nama_paket ?? '') }}"
           placeholder="Contoh: Paket Weekend Hemat"
           class="{{ $input }} {{ $errors->has('nama_paket') ? $bad : $ok }}">
    @error('nama_paket')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
  </div>

  <div>
    <label for="jenis_paket" class="text-sm font-medium">Jenis Paket</label>
    <select id="jenis_paket" name="jenis_paket"
            class="{{ $input }} {{ $errors->has('jenis_paket') ? $bad : $ok }}">
      @foreach(['Lepas Kunci', 'All-in', 'Luar Kota'] as $jenis)
        <option value="{{ $jenis }}" @selected(old('jenis_paket', $paket->jenis_paket ?? '') === $jenis)>
          {{ $jenis }}
        </option>
      @endforeach
    </select>
    @error('jenis_paket')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
  </div>

  <div>
    <label for="durasi" class="text-sm font-medium">Durasi Sewa (Hari)</label>
    <input type="number" id="durasi" name="durasi" min="1"
           value="{{ old('durasi', $paket->durasi ?? '') }}"
           placeholder="Contoh: 1"
           class="{{ $input }} {{ $errors->has('durasi') ? $bad : $ok }}">
    @error('durasi')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
  </div>

  <div class="sm:col-span-2">
    <label for="harga" class="text-sm font-medium">Harga (Rp)</label>
    <input type="number" id="harga" name="harga" min="0"
           value="{{ old('harga', $paket->harga ?? '') }}"
           placeholder="Contoh: 350000"
           class="{{ $input }} {{ $errors->has('harga') ? $bad : $ok }}">
    @error('harga')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
  </div>

  <div class="sm:col-span-2">
    <label for="ketentuan" class="text-sm font-medium">Ketentuan</label>
    <textarea id="ketentuan" name="ketentuan" rows="4"
              placeholder="Masukkan ketentuan paket..."
              class="{{ $input }} {{ $errors->has('ketentuan') ? $bad : $ok }}">{{ old('ketentuan', $paket->ketentuan ?? '') }}</textarea>
    @error('ketentuan')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
  </div>
</div>