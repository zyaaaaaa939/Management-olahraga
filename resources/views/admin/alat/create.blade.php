@extends('layouts.app')
@section('content')

<h1 class="text-2xl font-bold mb-4">Tambah Alat</h1>
<form method="POST" action="{{ route('admin.alat.store') }}" enctype="multipart/form-data" class="max-w-xl space-y-4">
  @csrf
  <div>
    <label class="block text-sm font-medium mb-1">Nama Barang</label>
    <input name="nama_barang" value="{{ old('nama_barang') }}" class="w-full rounded-xl border px-3 py-2" required>
    @error('nama_barang') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Status</label>
    <select name="status_barang" class="w-full rounded-xl border px-3 py-2">
      <option value="tersedia">Tersedia</option>
      <option value="dipinjam">Dipinjam</option>
      <option value="rusak">Rusak</option>
    </select>
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Jumlah</label>
    <input type="number" name="jumlah_barang" value="{{ old('jumlah_barang',0) }}" min="0" class="w-full rounded-xl border px-3 py-2" required>
    @error('jumlah_barang') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Gambar</label>
    <input type="file" name="gambar_barang" accept="image/*" class="w-full rounded-xl border px-3 py-2">
  </div>
  <button class="rounded-xl bg-slate-900 text-white px-4 py-2">Simpan</button>
</form>
@endsection