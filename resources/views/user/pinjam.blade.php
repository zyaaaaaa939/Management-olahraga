@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-8">
    <div class="bg-white shadow-lg rounded-2xl p-8">
        <h1 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
            Pinjam <span class="text-slate-900">{{ $alat->nama_barang }}</span>
        </h1>

        <form method="POST" action="{{ route('pinjam.store', $alat) }}" class="space-y-5">
            @csrf

            {{-- Nama Peminjam --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Peminjam</label>
                <input name="nama_peminjam"
                       value="{{ old('nama_peminjam', auth()->user()->name ?? '') }}"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition"
                       required>
                @error('nama_peminjam') 
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p> 
                @enderror
            </div>

            {{-- Jumlah --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Jumlah</label>
                <input type="number" name="jumlah_barang"
                       value="{{ old('jumlah_barang',1) }}" min="1" max="{{ $alat->jumlah_barang }}"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition"
                       required>
                @error('jumlah_barang') 
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p> 
                @enderror
            </div>

            {{-- Tanggal --}}
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition"
                           required>
                    @error('tanggal_pinjam') 
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition"
                           required>
                    @error('tanggal_kembali') 
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>
            </div>

            {{-- Tombol --}}
            <div class="pt-4">
                <button
                    class="w-full rounded-xl bg-gradient-to-r from-slate-900 to-slate-700 text-white font-semibold px-4 py-3 shadow hover:opacity-90 transition">
                    🚀 Kirim Permintaan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
