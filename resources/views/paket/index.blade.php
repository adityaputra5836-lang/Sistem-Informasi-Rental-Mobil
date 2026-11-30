@extends('layouts.admin')

@section('title', 'Daftar Paket Rental')

@section('content')
@php
    $isAdmin = auth()->user()->role === 'admin';
    $badge = [
        'Lepas Kunci' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'All-in'      => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'Luar Kota'   => 'bg-violet-50 text-violet-700 ring-violet-200',
    ];
@endphp

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
  <div>
    <h1 class="text-2xl font-bold">Daftar Paket Rental</h1>
    <p class="text-sm text-slate-500">Kelola semua paket rental mobil di sini</p>
  </div>
  @if($isAdmin)
    <a href="{{ route('paket.create') }}"
       class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-5 py-2 text-sm font-medium text-white hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300">
      <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
      </svg>
      Tambah Paket Baru
    </a>
  @endif
</div>

@if(session('success'))
  <div class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
    {{ session('success') }}
  </div>
@endif

{{-- Statistik --}}
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
  <div class="rounded-2xl bg-white p-5 shadow-sm">
    <p class="text-xs text-slate-500">Total Paket</p>
    <p class="mt-1 text-xl font-bold">{{ $stats['total'] }}</p>
  </div>
  <div class="rounded-2xl bg-white p-5 shadow-sm">
    <p class="text-xs text-slate-500">Harga Termurah</p>
    <p class="mt-1 text-xl font-bold text-emerald-600">Rp {{ number_format($stats['termurah'], 0, ',', '.') }}</p>
  </div>
  <div class="rounded-2xl bg-white p-5 shadow-sm">
    <p class="text-xs text-slate-500">Harga Termahal</p>
    <p class="mt-1 text-xl font-bold text-amber-500">Rp {{ number_format($stats['termahal'], 0, ',', '.') }}</p>
  </div>
</div>

<div class="rounded-2xl bg-white p-6 shadow-sm">

  {{-- Pencarian --}}
  <form method="GET" action="{{ route('paket.index') }}" class="mb-5 flex flex-wrap gap-2">
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama paket..."
           class="w-full max-w-xs rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200">
    <button type="submit"
            class="rounded-xl bg-amber-400 px-5 py-2 text-sm font-medium text-white hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300">
      Cari
    </button>
    @if($q)
      <a href="{{ route('paket.index') }}"
         class="rounded-xl border border-slate-200 px-5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
        Reset
      </a>
    @endif
  </form>

  {{-- Tabel --}}
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead>
        <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
          <th class="px-3 py-3 font-medium">No</th>
          <th class="px-3 py-3 font-medium">Nama Paket</th>
          <th class="px-3 py-3 font-medium">Jenis Paket</th>
          <th class="px-3 py-3 font-medium">Durasi</th>
          <th class="px-3 py-3 font-medium">Harga</th>
          <th class="px-3 py-3 font-medium">Ketentuan</th>
          @if($isAdmin)<th class="px-3 py-3 text-right font-medium">Aksi</th>@endif
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        @forelse($pakets as $paket)
          <tr class="hover:bg-slate-50">
            <td class="px-3 py-3 text-slate-500">{{ $pakets->firstItem() + $loop->index }}</td>
            <td class="px-3 py-3 font-semibold">{{ $paket->nama_paket }}</td>
            <td class="px-3 py-3">
              <span class="inline-block rounded-full px-3 py-1 text-xs font-medium ring-1 {{ $badge[$paket->jenis_paket] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                {{ $paket->jenis_paket }}
              </span>
            </td>
            <td class="px-3 py-3">{{ $paket->durasi }} Hari</td>
            <td class="whitespace-nowrap px-3 py-3">Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
            <td class="max-w-xs truncate px-3 py-3 text-slate-500">{{ $paket->ketentuan ?: '-' }}</td>
            @if($isAdmin)
              <td class="px-3 py-3">
                <div class="flex items-center justify-end gap-2">
                  <a href="{{ route('paket.edit', $paket) }}" title="Edit" aria-label="Edit {{ $paket->nama_paket }}"
                     class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-amber-400 hover:text-white hover:ring-amber-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                    </svg>
                  </a>
                  <form action="{{ route('paket.destroy', $paket) }}" method="POST"
                        onsubmit="return confirm(@js('Hapus paket '.$paket->nama_paket.'? Data tidak bisa dikembalikan.'))">
                    @csrf
                    @method('DELETE')
                    <button type="submit" title="Hapus" aria-label="Hapus {{ $paket->nama_paket }}"
                            class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-red-500 hover:text-white hover:ring-red-500">
                      <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                      </svg>
                    </button>
                  </form>
                </div>
              </td>
            @endif
          </tr>
        @empty
          <tr>
            <td colspan="{{ $isAdmin ? 7 : 6 }}" class="px-3 py-8 text-center text-sm text-slate-400">
              Belum ada data paket rental.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-5">
    {{ $pakets->links() }}
  </div>
</div>
@endsection