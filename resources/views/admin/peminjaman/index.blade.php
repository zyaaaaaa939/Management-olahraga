@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-4">Daftar Peminjaman</h1>
<div class="overflow-x-auto rounded-2xl border bg-white">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-50">
      <tr>
        <th class="p-3 text-left">No</th>
        <th class="p-3 text-left">Nama Peminjam</th>
        <th class="p-3 text-left">Nama Barang</th>
        <th class="p-3 text-left">Jumlah</th>
        <th class="p-3 text-left">Tgl Pinjam</th>
        <th class="p-3 text-left">Tgl Kembali</th>
        <th class="p-3 text-left">Status</th>
        <th class="p-3 text-left">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($list as $i => $p)
      <tr class="border-t">
        <td class="p-3">{{ $list->firstItem() + $i }}</td>
        <td class="p-3">{{ $p->nama_peminjam }}</td>
        <td class="p-3">{{ $p->nama_barang }}</td>
        <td class="p-3">{{ $p->jumlah_barang }}</td>
        <td class="p-3">{{ \Illuminate\Support\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
        <td class="p-3">{{ \Illuminate\Support\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}</td>
        <td class="p-3">{{ ucfirst($p->status) }}</td>
        <td class="p-3">
          @if($p->status==='pending')
            <form class="inline" method="POST" action="{{ route('admin.peminjaman.approve',$p) }}">
              @csrf @method('PATCH')
              <button class="px-3 py-1 rounded-lg border">Approve</button>
            </form>
            <form class="inline" method="POST" action="{{ route('admin.peminjaman.decline',$p) }}">
              @csrf @method('PATCH')
              <button class="px-3 py-1 rounded-lg border">Decline</button>
            </form>
          @elseif($p->status==='approved')
            <form class="inline" method="POST" action="{{ route('admin.peminjaman.returned',$p) }}">
              @csrf @method('PATCH')
              <button class="px-3 py-1 rounded-lg border">Tandai Dikembalikan</button>
            </form>
          @else
            -
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
<div class="mt-4">{{ $list->links() }}</div>
@endsection
