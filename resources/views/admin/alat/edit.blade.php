@extends('layouts.app')
@section('content')

<h1 class="text-2xl font-bold mb-4">Edit Alat</h1>
<form method="POST" action="{{ route('admin.alat.update',$alat) }}" enctype="multipart/form-data" class="max-w-xl space-y-4">
  @csrf @method('PUT')
  <div>
    <label class="block text-sm font-medium mb-1">Nama Barang</label>
    <input name="nama_barang" value="{{ old('nama_barang',$alat->nama_barang) }}" class="w-full rounded-xl border px-3 py-2" required>
    @error('nama_barang') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Status</label>
    <select name="status_barang" class="w-full rounded-xl border px-3 py-2">
      @foreach(['tersedia','dipinjam','rusak'] as $s)
      <option value="{{ $s }}" @selected($alat->status_barang===$s)>{{ ucfirst($s) }}</option>
      @endforeach
    </select>
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Jumlah</label>
    <input type="number" name="jumlah_barang" value="{{ old('jumlah_barang',$alat->jumlah_barang) }}" min="0" class="w-full rounded-xl border px-3 py-2" required>
    @error('jumlah_barang') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Gambar (opsional)</label>
    <input type="file" name="gambar_barang" accept="image/*" class="w-full rounded-xl border px-3 py-2">
    @if($alat->gambar_barang)
    <img src="{{ asset('storage/'.$alat->gambar_barang) }}" class="h-16 mt-2 rounded">
    @endif
  </div>
  <button class="rounded-xl bg-slate-900 text-white px-4 py-2">Update</button>
</form>
@endsection