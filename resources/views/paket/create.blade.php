@extends('layouts.admin')

@section('title', 'Tambah Paket Rental')

@section('content')
<div class="mb-6">
  <h1 class="text-2xl font-bold">Tambah Paket Rental</h1>
  <p class="text-sm text-slate-500">Isi data paket rental baru, lalu simpan.</p>
</div>

<form action="{{ route('paket.store') }}" method="POST"
      class="max-w-3xl space-y-5 rounded-2xl bg-white p-6 shadow-sm">
  @csrf
  @include('paket._form')

  <div class="flex justify-end gap-3">
    <a href="{{ route('paket.index') }}"
       class="rounded-xl border border-slate-200 px-5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
      Kembali
    </a>
    <button type="submit"
            class="rounded-xl bg-amber-400 px-6 py-2 font-medium text-white hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300">
      Simpan paket
    </button>
  </div>
</form>
@endsection