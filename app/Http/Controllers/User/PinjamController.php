<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AlatOlahraga;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PinjamController extends Controller
{
    public function create(AlatOlahraga $alat)
    {
        return view('user.pinjam', compact('alat'));
    }

    public function store(Request $r, AlatOlahraga $alat)
    {
        $data = $r->validate([
            'nama_peminjam'   => 'required|string|max:100',
            'jumlah_barang'   => 'required|integer|min:1',
            'tanggal_pinjam'  => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        if ($data['jumlah_barang'] > $alat->jumlah_barang) {
            return back()->withErrors(['jumlah_barang' => 'Jumlah melebihi stok'])->withInput();
        }

        Peminjaman::create([
            'user_id'         => auth()->id(),
            'nama_peminjam'   => $data['nama_peminjam'],
            'nama_barang'     => $alat->nama_barang,
            'alat_olahraga_id' => $alat->id,
            'jumlah_barang'   => $data['jumlah_barang'],
            'tanggal_pinjam'  => $data['tanggal_pinjam'],
            'tanggal_kembali' => $data['tanggal_kembali'],
            'status'          => 'pending',
        ]);

        return redirect()->route('catalog')->with('ok', 'Permintaan peminjaman terkirim (menunggu persetujuan).');
    }
    public function riwayat()
    {
        $user = auth()->user();

        $list = Peminjaman::query()
            // jika nanti ada kolom user_id, ini akan bekerja duluan
            ->when(Schema::hasColumn('peminjamans', 'user_id'), function ($q) use ($user) {
                $q->where('user_id', $user->id);
            }, function ($q) use ($user) {
                // fallback: cocokkan ke beberapa kemungkinan identitas
                $q->where(function ($qq) use ($user) {
                    $qq->where('nama_peminjam', $user->name)
                        ->orWhere('nama_peminjam', $user->email);
                });
            })
            ->latest()
            ->paginate(10);

        return view('user.riwayat', compact('list'));
    }
}
