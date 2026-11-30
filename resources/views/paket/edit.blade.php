@extends('layouts.admin')

@section('title', 'Edit Paket Rental')

@section('content')
<div class="mb-6">
  <h1 class="text-2xl font-bold">Edit Paket Rental</h1>
  <p class="text-sm text-slate-500">Perbarui data paket: {{ $paket->nama_paket }}</p>
</div>

<form action="{{ route('paket.update', $paket) }}" method="POST"
      class="max-w-3xl space-y-5 rounded-2xl bg-white p-6 shadow-sm">
  @csrf
  @method('PUT')
  @include('paket._form')

  <div class="flex justify-end gap-3">
    <a href="{{ route('paket.index') }}"
       class="rounded-xl border border-slate-200 px-5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
      Batal
    </a>
    <button type="submit"
            class="rounded-xl bg-amber-400 px-6 py-2 font-medium text-white hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300">
      Simpan perubahan
    </button>
  </div>
</form>
@endsection