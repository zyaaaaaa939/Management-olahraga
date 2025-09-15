<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function index() {
        $list = Peminjaman::latest()->paginate(10);
        return view('admin.peminjaman.index', compact('list'));
    }

    public function approve(Peminjaman $p) {
        if ($p->status !== 'pending') return back();
        if ($p->item && $p->item->jumlah_barang >= $p->jumlah_barang) {
            $p->item->decrement('jumlah_barang', $p->jumlah_barang);
            if ($p->item->jumlah_barang === 0) {
                $p->item->update(['status_barang' => 'dipinjam']);
            }
        }
        $p->update(['status' => 'approved']);
        return back()->with('ok','Peminjaman disetujui.');
    }

    public function decline(Peminjaman $p) {
        if ($p->status === 'pending') {
            $p->update(['status' => 'declined']);
        }
        return back()->with('ok','Peminjaman ditolak.');
    }

    public function returned(Peminjaman $p) {
        if ($p->status === 'approved') {
            if ($p->item) {
                $p->item->increment('jumlah_barang', $p->jumlah_barang);
                $p->item->update(['status_barang' => 'tersedia']);
            }
            $p->update(['status' => 'returned']);
        }
        return back()->with('ok','Barang dikembalikan.');
    }
}
