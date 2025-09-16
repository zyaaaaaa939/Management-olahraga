@extends('layouts.app')
@section('content')

<div class="max-w-2xl mx-auto">
  <!-- Judul -->
  <div class="flex items-center gap-2 mb-6">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
    </svg>
    <h1 class="text-2xl font-bold text-slate-800">Tambah Alat</h1>
  </div>

  <!-- Card Form -->
  <div class="rounded-2xl bg-white shadow p-6 border space-y-5">
    <form method="POST" action="{{ route('admin.alat.store') }}" enctype="multipart/form-data" class="space-y-5">
      @csrf

      <!-- Nama Barang -->
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Barang</label>
        <input name="nama_barang" value="{{ old('nama_barang') }}"
               class="w-full rounded-xl border px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
               required>
        @error('nama_barang')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Status -->
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
        <select name="status_barang"
                class="w-full rounded-xl border px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
          <option value="tersedia">Tersedia</option>
          <option value="dipinjam">Dipinjam</option>
          <option value="rusak">Rusak</option>
          <option value="rusak_berat">Rusak Berat</option>
        </select>
      </div>

      <!-- Jumlah -->
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah</label>
        <input type="number" name="jumlah_barang" value="{{ old('jumlah_barang',0) }}" min="0"
               class="w-full rounded-xl border px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
               required>
        @error('jumlah_barang')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Gambar -->
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Gambar</label>
        <input type="file" name="gambar_barang" accept="image/*"
               class="w-full rounded-xl border px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
      </div>

      <!-- Tombol -->
      <div class="pt-3">
        <button
          class="w-full rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 font-semibold shadow transition duration-200">
          Simpan
        </button>
      </div>
    </form>
  </div>
</div>

@endsection
