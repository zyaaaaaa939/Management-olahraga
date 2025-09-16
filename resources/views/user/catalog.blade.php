@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <h1 class="text-3xl font-bold text-slate-800 mb-8 flex items-center gap-2">
        Daftar Alat Tersedia
    </h1>

    <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($items as $it)
        <div class="group rounded-2xl border bg-white shadow hover:shadow-lg overflow-hidden transition">
            {{-- Gambar --}}
            <div class="relative">
                <img src="{{ $it->gambar_barang ? asset('storage/'.$it->gambar_barang) : 'https://placehold.co/600x300?text=Alat' }}"
                    alt="{{ $it->nama_barang }}" 
                    class="w-full h-44 object-cover group-hover:scale-105 transition">
                <span class="absolute top-2 right-2 text-xs px-2 py-1 rounded-lg 
                    {{ $it->status_barang === 'tersedia' ? 'bg-green-100 text-green-700' : 
                       ($it->status_barang === 'dipinjam' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                    {{ ucfirst($it->status_barang) }}
                </span>
            </div>

            {{-- Info --}}
            <div class="p-4 space-y-2">
                <h2 class="font-semibold text-lg text-slate-800 truncate">{{ $it->nama_barang }}</h2>
                <div class="text-sm text-slate-600">
                    Stok: <span class="font-medium">{{ $it->jumlah_barang }}</span>
                </div>

                {{-- Tombol --}}
                @auth
                <a href="{{ route('pinjam.form', $it) }}"
                    class="mt-3 inline-flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-green-600 to-green-500 text-white font-medium px-3 py-2 shadow hover:opacity-90 transition">
                    Pinjam Barang
                </a>
                @else
                <a href="{{ route('login') }}"
                    class="mt-3 inline-flex w-full items-center justify-center rounded-xl bg-slate-200 text-slate-700 font-medium px-3 py-2 hover:bg-slate-300 transition">
                    🔑 Login untuk Pinjam
                </a>
                @endauth
            </div>
        </div>
        @empty
        <p class="col-span-full text-center text-slate-500">Tidak ada alat tersedia.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $items->links() }}
    </div>
</div>
@endsection
