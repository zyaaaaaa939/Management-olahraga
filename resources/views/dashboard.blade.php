<x-app-layout>
    @php
    $me = auth()->user();
    $isAdmin = $me && $me->role === 'admin';
    @endphp

    <h1 class="font-semibold text-2xl text-gray-800 mb-6">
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
            {{-- Statistik --}}
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('admin.alat.index') }}" class="rounded-2xl bg-gradient-to-r from-green-100 to-green-50 p-6 shadow hover:shadow-lg transition">
                    <div class="flex items-center gap-3">
                        <i class="fa fa-box text-green-600 text-xl"></i>
                        <div>
                            <div class="text-sm text-slate-600">Total Alat</div>
                            <div class="text-3xl font-bold text-green-700">{{ $totalAlat }}</div>
                        </div>
                    </div>
                </a>
                <a href="{{ route('admin.peminjaman.index') }}" class="rounded-2xl bg-gradient-to-r from-yellow-100 to-yellow-50 p-6 shadow hover:shadow-lg transition">
                    <div class="flex items-center gap-3">
                        <i class="fa fa-clock text-yellow-600 text-xl"></i>
                        <div>
                            <div class="text-sm text-slate-600">Pending</div>
                            <div class="text-3xl font-bold text-yellow-700">{{ $pendingAll }}</div>
                        </div>
                    </div>
                </a>
                <a href="{{ route('admin.peminjaman.index') }}" class="rounded-2xl bg-gradient-to-r from-blue-100 to-blue-50 p-6 shadow hover:shadow-lg transition">
                    <div class="flex items-center gap-3">
                        <i class="fa fa-handshake text-blue-600 text-xl"></i>
                        <div>
                            <div class="text-sm text-slate-600">Sedang Dipinjam</div>
                            <div class="text-3xl font-bold text-blue-700">{{ $approvedAll }}</div>
                        </div>
                    </div>
                </a>
                <div class="rounded-2xl bg-gradient-to-r from-gray-100 to-gray-50 p-6 shadow hover:shadow-lg transition">
                    <div class="flex items-center gap-3">
                        <i class="fa fa-undo text-gray-600 text-xl"></i>
                        <div>
                            <div class="text-sm text-slate-600">Dikembalikan</div>
                            <div class="text-3xl font-bold text-gray-700">{{ $returnedAll }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel --}}
            <div class="rounded-2xl border bg-white p-6 shadow">
                <h3 class="font-semibold mb-4 text-lg">📌 Peminjaman Pending Terbaru</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm border border-slate-200 rounded-xl overflow-hidden">
                        <thead class="bg-slate-100 text-slate-700">
                            <tr>
                                <th class="px-4 py-2 text-left">Peminjam</th>
                                <th class="px-4 py-2 text-left">Barang</th>
                                <th class="px-4 py-2 text-left">Jumlah</th>
                                <th class="px-4 py-2 text-left">Tgl Pinjam</th>
                                <th class="px-4 py-2 text-left">Tgl Kembali</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestPending as $p)
                            <tr class="border-t hover:bg-slate-50">
                                <td class="px-4 py-2">{{ $p->nama_peminjam }}</td>
                                <td class="px-4 py-2">{{ $p->nama_barang }}</td>
                                <td class="px-4 py-2">{{ $p->jumlah_barang }}</td>
                                <td class="px-4 py-2">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                                <td class="px-4 py-2">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-500">Tidak ada pending.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @else
    {{-- =========================
             DASHBOARD UNTUK USER
        ========================== --}}
    @php
    $totalAlatTersedia = \App\Models\AlatOlahraga::tersedia()->count();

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
                {{-- Deskripsi Tentang Peminjaman --}}
        <div class="rounded-2xl bg-white p-6 shadow">
            <h2 class="text-xl font-semibold mb-2">Cara Peminjaman Alat</h2>
            <p class="text-slate-600 mb-2">
                Selamat datang, <b>{{ $me->name }}</b>!  
                Berikut alur peminjaman alat olahraga:
            </p>
            <ol class="list-decimal list-inside text-slate-700 space-y-1">
                <li>Buka menu <b>Catalog</b> untuk memilih alat yang ingin dipinjam.</li>
                <li>Ajukan permintaan peminjaman dan tunggu <span class="text-yellow-600 font-medium">persetujuan admin</span>.</li>
                <li>Jika disetujui, status berubah menjadi <span class="text-blue-600 font-medium">Sedang Dipinjam</span>.</li>
                <li>Kembalikan alat sesuai <span class="text-red-600 font-medium">tanggal pengembalian</span> yang ditentukan.</li>
            </ol>
        </div>

            {{-- Statistik User --}}
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('catalog') }}" class="rounded-2xl bg-gradient-to-r from-green-100 to-green-50 p-6 shadow hover:shadow-lg transition">
                    <div class="text-sm text-slate-600">Alat Tersedia</div>
                    <div class="text-3xl font-bold text-green-700">{{ $totalAlatTersedia }}</div>
                </a>
                <a href="{{ route('pinjam.riwayat') }}" class="rounded-2xl bg-gradient-to-r from-yellow-100 to-yellow-50 p-6 shadow hover:shadow-lg transition">
                    <div class="text-sm text-slate-600">Pending</div>
                    <div class="text-3xl font-bold text-yellow-700">{{ $pending }}</div>
                </a>
                <a href="{{ route('pinjam.riwayat') }}" class="rounded-2xl bg-gradient-to-r from-blue-100 to-blue-50 p-6 shadow hover:shadow-lg transition">
                    <div class="text-sm text-slate-600">Sedang Dipinjam</div>
                    <div class="text-3xl font-bold text-blue-700">{{ $approved }}</div>
                </a>
                <a href="{{ route('pinjam.riwayat') }}" class="rounded-2xl bg-gradient-to-r from-gray-100 to-gray-50 p-6 shadow hover:shadow-lg transition">
                    <div class="text-sm text-slate-600">Dikembalikan</div>
                    <div class="text-3xl font-bold text-gray-700">{{ $returned }}</div>
                </a>
            </div>

            {{-- Pengembalian Terdekat --}}
            <div class="rounded-2xl border-l-4 border-red-500 bg-white p-6 shadow">
                <h3 class="font-semibold mb-3 text-lg">⏰ Pengembalian Terdekat</h3>
                @if($nextReturn)
                <div class="text-sm">
                    <div class="text-slate-600">Barang</div>
                    <div class="font-medium mb-2">{{ $nextReturn->nama_barang }}</div>
                    <div class="text-slate-600">Tanggal Kembali</div>
                    <div class="font-medium text-red-600 bg-red-100 inline-block px-2 py-1 rounded">
                        {{ \Carbon\Carbon::parse($nextReturn->tanggal_kembali)->format('d/m/Y') }}
                    </div>
                </div>
                @else
                <div class="text-sm text-slate-500">Tidak ada jadwal pengembalian.</div>
                @endif
            </div>

            {{-- Info Ditolak --}}
            @if($declined > 0)
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 shadow">
                <div class="text-sm text-red-700">
                    ❌ Ada <b>{{ $declined }}</b> permintaan ditolak. 
                    Cek di <a class="underline font-medium" href="{{ route('pinjam.riwayat') }}">Riwayat</a>.
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif
</x-app-layout>
