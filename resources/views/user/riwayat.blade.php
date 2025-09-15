<x-app-layout>
    <h1 class="font-semibold text-xl text-gray-800">
        Riwayat Peminjaman
    </h1>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-3 py-2 text-left">Nama Barang</th>
                            <th class="px-3 py-2 text-left">Jumlah</th>
                            <th class="px-3 py-2 text-left">Tanggal Pinjam</th>
                            <th class="px-3 py-2 text-left">Tanggal Kembali</th>
                            <th class="px-3 py-2 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($list as $p)
                        <tr class="border-t">
                            <td class="px-3 py-2">{{ $p->nama_barang }}</td>
                            <td class="px-3 py-2">{{ $p->jumlah_barang }}</td>
                            <td class="px-3 py-2">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                            <td class="px-3 py-2">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}</td>
                            <td class="px-3 py-2">
                                @php
                                $color = match($p->status) {
                                'pending' => 'text-yellow-600',
                                'approved' => 'text-green-600',
                                'declined' => 'text-red-600',
                                'returned' => 'text-gray-500',
                                default => 'text-slate-600'
                                };
                                @endphp
                                <span class="font-semibold {{ $color }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-3 py-4 text-center text-slate-500">
                                Belum ada data peminjaman.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $list->links() }}
            </div>
        </div>
    </div>
</x-app-layout>