@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>
<div class="grid md:grid-cols-3 gap-4">
  <a href="{{ route('admin.alat.index') }}" class="rounded-2xl border bg-white p-4 shadow-sm">
    <div class="text-sm text-slate-500">Total Alat</div>
    <div class="text-3xl font-bold">{{ \App\Models\AlatOlahraga::count() }}</div>
  </a>
  <a href="{{ route('admin.peminjaman.index') }}" class="rounded-2xl border bg-white p-4 shadow-sm">
    <div class="text-sm text-slate-500">Peminjaman Pending</div>
    <div class="text-3xl font-bold">{{ \App\Models\Peminjaman::where('status','pending')->count() }}</div>
  </a>
</div>
@endsection
