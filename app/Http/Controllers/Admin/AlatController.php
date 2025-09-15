<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlatOlahraga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    public function index() {
        $items = AlatOlahraga::latest()->paginate(10);
        return view('admin.alat.index', compact('items'));
    }

    public function create() {
        return view('admin.alat.create');
    }

    public function store(Request $r) {
        $data = $r->validate([
            'nama_barang' => 'required|string|max:100',
            'status_barang' => 'required|in:tersedia,dipinjam,rusak',
            'jumlah_barang' => 'required|integer|min:0',
            'gambar_barang' => 'nullable|image|max:2048',
        ]);

        if ($r->hasFile('gambar_barang')) {
            $data['gambar_barang'] = $r->file('gambar_barang')->store('alat', 'public');
        }

        AlatOlahraga::create($data);
        return redirect()->route('admin.alat.index')->with('ok','Barang ditambahkan.');
    }

    public function edit(AlatOlahraga $alat) {
        return view('admin.alat.edit', compact('alat'));
    }

    public function update(Request $r, AlatOlahraga $alat) {
        $data = $r->validate([
            'nama_barang' => 'required|string|max:100',
            'status_barang' => 'required|in:tersedia,dipinjam,rusak',
            'jumlah_barang' => 'required|integer|min:0',
            'gambar_barang' => 'nullable|image|max:2048',
        ]);
        if ($r->hasFile('gambar_barang')) {
            if ($alat->gambar_barang) Storage::disk('public')->delete($alat->gambar_barang);
            $data['gambar_barang'] = $r->file('gambar_barang')->store('alat', 'public');
        }
        $alat->update($data);
        return redirect()->route('admin.alat.index')->with('ok','Barang diubah.');
    }

    public function destroy(AlatOlahraga $alat) {
        if ($alat->gambar_barang) Storage::disk('public')->delete($alat->gambar_barang);
        $alat->delete();
        return back()->with('ok','Barang dihapus.');
    }
}
