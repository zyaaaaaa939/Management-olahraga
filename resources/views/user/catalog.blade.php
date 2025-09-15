@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Daftar Alat Tersedia</h1>

<div class="grid md:grid-cols-3 gap-5">
  @forelse($items as $it)
  <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
    <img src="{{ $it->gambar_barang ? asset('storage/'.$it->gambar_barang) : 'https://placehold.co/600x300?text=Alat' }}"
      alt="{{ $it->nama_barang }}" class="w-full h-40 object-cover">
    <div class="p-4 space-y-2">
      <h2 class="font-semibold">{{ $it->nama_barang }}</h2>
      <div class="text-sm text-slate-600">Status: <span class="font-medium">{{ ucfirst($it->status_barang) }}</span></div>
      <div class="text-sm text-slate-600">Stok: <span class="font-medium">{{ $it->jumlah_barang }}</span></div>
      @auth
      <a href="{{ route('pinjam.form', $it) }}"
        class="inline-flex mt-2 items-center justify-center rounded-xl border px-3 py-2 hover:bg-slate-50">
        Pinjam Barang
      </a>
      @else
      <a href="{{ route('login') }}" class="inline-flex mt-2 rounded-xl border px-3 py-2 hover:bg-slate-50">
        Login untuk Pinjam
      </a>
      @endauth
    </div>
  </div>
  @empty
  <p>Tidak ada alat tersedia.</p>
  @endforelse
</div>

<div class="mt-6">{{ $items->links() }}</div>
@endsection