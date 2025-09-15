@extends('layouts.app')
@section('content')

<div class="flex items-center justify-between mb-4">
  <h1 class="text-2xl font-bold">Daftar Alat</h1>
  <a href="{{ route('admin.alat.create') }}" class="rounded-xl bg-slate-900 text-white px-4 py-2">Tambah Alat</a>
</div>

<div class="overflow-x-auto rounded-2xl border bg-white">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-50">
      <tr>
        <th class="p-3 text-left">No</th>
        <th class="p-3 text-left">Nama</th>
        <th class="p-3 text-left">Status</th>
        <th class="p-3 text-left">Gambar</th>
        <th class="p-3 text-left">Jumlah</th>
        <th class="p-3 text-left">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($items as $i => $it)
      <tr class="border-t">
        <td class="p-3">{{ $items->firstItem() + $i }}</td>
        <td class="p-3">{{ $it->nama_barang }}</td>
        <td class="p-3">{{ ucfirst($it->status_barang) }}</td>
        <td class="p-3">
          @if($it->gambar_barang)
          <img src="{{ asset('storage/'.$it->gambar_barang) }}" class="h-10 rounded">
          @else - @endif
        </td>
        <td class="p-3">{{ $it->jumlah_barang }}</td>
        <td class="p-3 flex gap-2">
          <a href="{{ route('admin.alat.edit',$it) }}" class="px-3 py-1 rounded-lg border">Edit</a>
          <form method="POST" action="{{ route('admin.alat.destroy',$it) }}" onsubmit="return confirm('Hapus barang?')">
            @csrf @method('DELETE')
            <button class="px-3 py-1 rounded-lg border">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection