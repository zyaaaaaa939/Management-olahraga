@extends('layouts.app')
@section('content')

<h1 class="text-2xl font-bold mb-6 text-slate-800">Daftar Peminjaman</h1>

<div class="overflow-x-auto rounded-2xl border bg-white shadow">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-100 text-slate-700">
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
    <tbody class="divide-y">
      @foreach($list as $i => $p)
      <tr class="hover:bg-slate-50">
        <td class="p-3">{{ $list->firstItem() + $i }}</td>
        <td class="p-3 font-medium text-slate-800">{{ $p->nama_peminjam }}</td>
        <td class="p-3">{{ $p->nama_barang }}</td>
        <td class="p-3">{{ $p->jumlah_barang }}</td>
        <td class="p-3">{{ \Illuminate\Support\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
        <td class="p-3">{{ \Illuminate\Support\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}</td>

        <!-- Status pakai badge -->
        <td class="p-3">
          @php
            $statusColors = [
              'pending'  => 'bg-yellow-100 text-yellow-700',
              'approved' => 'bg-green-100 text-green-700',
              'declined' => 'bg-red-100 text-red-700',
              'returned' => 'bg-slate-100 text-slate-600',
            ];
          @endphp
          <span class="px-2 py-1 rounded-lg text-xs font-semibold 
                       {{ $statusColors[$p->status] ?? 'bg-slate-100 text-slate-700' }}">
            {{ ucfirst($p->status) }}
          </span>
        </td>

        <!-- Aksi -->
        <td class="p-3 space-x-2">
          @if($p->status==='pending')
            <form class="inline" method="POST" action="{{ route('admin.peminjaman.approve',$p) }}">
              @csrf @method('PATCH')
              <button class="px-3 py-1 rounded-lg bg-green-100 text-green-700 hover:bg-green-200 text-xs font-semibold">
                 Approve
              </button>
            </form>
            <form class="inline" method="POST" action="{{ route('admin.peminjaman.decline',$p) }}">
              @csrf @method('PATCH')
              <button class="px-3 py-1 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 text-xs font-semibold">
                Decline
              </button>
            </form>
          @elseif($p->status==='approved')
            <form class="inline" method="POST" action="{{ route('admin.peminjaman.returned',$p) }}">
              @csrf @method('PATCH')
              <button class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold">
                Tandai Dikembalikan
              </button>
            </form>
          @else
            <span class="text-slate-400">-</span>
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="mt-6">{{ $list->links() }}</div>
@endsection
