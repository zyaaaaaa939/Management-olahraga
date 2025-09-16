@extends('layouts.app')
@section('content')

<div class="flex items-center justify-between mb-6">
  <h1 class="text-2xl font-bold text-slate-800"> Daftar Alat</h1>
  <a href="{{ route('admin.alat.create') }}" 
     class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 shadow">
     + Tambah Alat
  </a>
</div>

<div class="overflow-x-auto rounded-2xl border bg-white shadow">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-100 text-slate-700">
      <tr>
        <th class="p-3 text-left">No</th>
        <th class="p-3 text-left">Nama</th>
        <th class="p-3 text-left">Status</th>
        <th class="p-3 text-left">Gambar</th>
        <th class="p-3 text-left">Jumlah</th>
        <th class="p-3 text-left">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y">
      @foreach($items as $i => $it)
      <tr class="hover:bg-slate-50">
        <td class="p-3">{{ $items->firstItem() + $i }}</td>
        <td class="p-3 font-medium text-slate-800">{{ $it->nama_barang }}</td>
        
        <!-- Status pakai badge -->
        <td class="p-3">
          @php
            $statusColors = [
              'tersedia' => 'bg-green-100 text-green-700',
              'dipinjam' => 'bg-yellow-100 text-yellow-700',
              'rusak'    => 'bg-red-100 text-red-700',
            ];
          @endphp
          <span class="px-2 py-1 rounded-lg text-xs font-semibold 
                       {{ $statusColors[$it->status_barang] ?? 'bg-slate-100 text-slate-700' }}">
            {{ ucfirst($it->status_barang) }}
          </span>
        </td>

        <!-- Gambar -->
        <td class="p-3">
          @if($it->gambar_barang)
            <img src="{{ asset('storage/'.$it->gambar_barang) }}" class="h-12 w-12 object-cover rounded-lg border">
          @else
            <span class="text-slate-400 text-sm">-</span>
          @endif
        </td>

        <td class="p-3">{{ $it->jumlah_barang }}</td>

        <!-- Aksi -->
        <td class="p-3 flex gap-2">
          <a href="{{ route('admin.alat.edit',$it) }}" 
             class="px-3 py-1 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 text-xs font-semibold">
            Edit
          </a>
          <form method="POST" action="{{ route('admin.alat.destroy',$it) }}" 
                onsubmit="return confirm('Yakin hapus barang ini?')">
            @csrf @method('DELETE')
            <button class="px-3 py-1 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 text-xs font-semibold">
              Hapus
            </button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="mt-6">{{ $items->links() }}</div>
@endsection
