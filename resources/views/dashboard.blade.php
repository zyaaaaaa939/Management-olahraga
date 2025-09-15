<x-app-layout>
    @php
    $me = auth()->user();
    $isAdmin = $me && $me->role === 'admin';
    @endphp

    <h1 class="font-semibold text-xl text-gray-800">
        {{ $isAdmin ? 'Dashboard Admin' : 'Dashboard' }}
    </h1>

    @if($isAdmin)
    {{-- =========================
             DASHBOARD UNTUK ADMIN
        ========================== --}}
    @php
    $totalAlat = \App\Models\AlatOlahraga::count();
    $pendingAll = \App\Models\Peminjaman::where('status','pending')->count();
    $approvedAll = \App\Models\Peminjaman::where('status','approved')->count();
    $returnedAll = \App\Models\Peminjaman::where('status','returned')->count();

    $latestPending = \App\Models\Peminjaman::where('status','pending')
    ->latest()->take(5)->get();
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('admin.alat.index') }}" class="rounded-2xl border bg-white p-4 shadow-sm">
                    <div class="text-sm text-slate-500">Total Alat</div>
                    <div class="text-3xl font-bold">{{ $totalAlat }}</div>
                </a>
                <a href="{{ route('admin.peminjaman.index') }}" class="rounded-2xl border bg-white p-4 shadow-sm">
                    <div class="text-sm text-slate-500">Peminjaman Pending</div>
                    <div class="text-3xl font-bold">{{ $pendingAll }}</div>
                </a>
                <a href="{{ route('admin.peminjaman.index') }}" class="rounded-2xl border bg-white p-4 shadow-sm">
                    <div class="text-sm text-slate-500">Sedang Dipinjam (Approved)</div>
                    <div class="text-3xl font-bold">{{ $approvedAll }}</div>
                </a>
                <div class="rounded-2xl border bg-white p-4 shadow-sm">
                    <div class="text-sm text-slate-500">Dikembalikan</div>
                    <div class="text-3xl font-bold">{{ $returnedAll }}</div>
                </div>
            </div>

            <div class="grid gap-4 lg:grid-cols-3">
                <div class="rounded-2xl border bg-white p-4 shadow-sm lg:col-span-2">
                    <h3 class="font-semibold mb-3">Peminjaman Pending Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-3 py-2 text-left">Peminjam</th>
                                    <th class="px-3 py-2 text-left">Barang</th>
                                    <th class="px-3 py-2 text-left">Jumlah</th>
                                    <th class="px-3 py-2 text-left">Tgl Pinjam</th>
                                    <th class="px-3 py-2 text-left">Tgl Kembali</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestPending as $p)
                                <tr class="border-t">
                                    <td class="px-3 py-2">{{ $p->nama_peminjam }}</td>
                                    <td class="px-3 py-2">{{ $p->nama_barang }}</td>
                                    <td class="px-3 py-2">{{ $p->jumlah_barang }}</td>
                                    <td class="px-3 py-2">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                                    <td class="px-3 py-2">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-3 py-4 text-center text-slate-500">Tidak ada pending.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @else
    {{-- =========================
             DASHBOARD UNTUK USER
        ========================== --}}
    @php
    // Statistik alat tersedia
    $totalAlatTersedia = \App\Models\AlatOlahraga::tersedia()->count();

    // Query pinjaman milik user (mendukung skema lama dan baru)
    $q = \App\Models\Peminjaman::query();
    if (\Illuminate\Support\Facades\Schema::hasColumn('peminjamans','user_id')) {
    $q->where('user_id', $me->id);
    } else {
    $q->where(function($qq) use ($me){
    $qq->where('nama_peminjam', $me->name)
    ->orWhere('nama_peminjam', $me->email);
    });
    }

    $pending = (clone $q)->where('status','pending')->count();
    $approved = (clone $q)->where('status','approved')->count();
    $returned = (clone $q)->where('status','returned')->count();
    $declined = (clone $q)->where('status','declined')->count();

    $nextReturn = (clone $q)->where('status','approved')
    ->whereDate('tanggal_kembali','>=', now()->toDateString())
    ->orderBy('tanggal_kembali','asc')
    ->first();
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('catalog') }}" class="rounded-2xl border bg-white p-4 shadow-sm">
                    <div class="text-sm text-slate-500">Alat Tersedia</div>
                    <div class="text-3xl font-bold">{{ $totalAlatTersedia }}</div>
                </a>
                <a href="{{ route('pinjam.riwayat') }}" class="rounded-2xl border bg-white p-4 shadow-sm">
                    <div class="text-sm text-slate-500">Pending</div>
                    <div class="text-3xl font-bold">{{ $pending }}</div>
                </a>
                <a href="{{ route('pinjam.riwayat') }}" class="rounded-2xl border bg-white p-4 shadow-sm">
                    <div class="text-sm text-slate-500">Sedang Dipinjam</div>
                    <div class="text-3xl font-bold">{{ $approved }}</div>
                </a>
                <a href="{{ route('pinjam.riwayat') }}" class="rounded-2xl border bg-white p-4 shadow-sm">
                    <div class="text-sm text-slate-500">Dikembalikan</div>
                    <div class="text-3xl font-bold">{{ $returned }}</div>
                </a>
            </div>

            <div class="grid gap-4 lg:grid-cols-3">
                <div class="rounded-2xl border bg-white p-4 shadow-sm">
                    <h3 class="font-semibold mb-3">Pengembalian Terdekat</h3>
                    @if($nextReturn)
                    <div class="text-sm">
                        <div class="text-slate-600">Barang</div>
                        <div class="font-medium mb-2">{{ $nextReturn->nama_barang }}</div>
                        <div class="text-slate-600">Tanggal Kembali</div>
                        <div class="font-medium">
                            {{ \Carbon\Carbon::parse($nextReturn->tanggal_kembali)->format('d/m/Y') }}
                        </div>
                    </div>
                    @else
                    <div class="text-sm text-slate-500">Tidak ada jadwal pengembalian.</div>
                    @endif
                </div>
            </div>

            @if($declined > 0)
            <div class="rounded-2xl border bg-white p-4 shadow-sm">
                <div class="text-sm text-red-600">
                    Ada {{ $declined }} permintaan ditolak. Cek di
                    <a class="underline" href="{{ route('pinjam.riwayat') }}">Riwayat</a>.
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif
</x-app-layout>