@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Pinjam: {{ $alat->nama_barang }}</h1>

<form method="POST" action="{{ route('pinjam.store', $alat) }}" class="max-w-lg space-y-4">
  @csrf
  <div>
    <label class="block text-sm font-medium mb-1">Nama Peminjam</label>
    <input name="nama_peminjam" value="{{ old('nama_peminjam', auth()->user()->name ?? '') }}"
           class="w-full rounded-xl border px-3 py-2" required>
    @error('nama_peminjam') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">Jumlah</label>
    <input type="number" name="jumlah_barang" value="{{ old('jumlah_barang',1) }}" min="1" max="{{ $alat->jumlah_barang }}"
           class="w-full rounded-xl border px-3 py-2" required>
    @error('jumlah_barang') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
  </div>

  <div class="grid md:grid-cols-2 gap-4">
    <div>
      <label class="block text-sm font-medium mb-1">Tanggal Pinjam</label>
      <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}"
             class="w-full rounded-xl border px-3 py-2" required>
      @error('tanggal_pinjam') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Tanggal Kembali</label>
      <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}"
             class="w-full rounded-xl border px-3 py-2" required>
      @error('tanggal_kembali') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
  </div>

  <button class="rounded-xl bg-slate-900 text-white px-4 py-2">Kirim Permintaan</button>
</form>
@endsection
