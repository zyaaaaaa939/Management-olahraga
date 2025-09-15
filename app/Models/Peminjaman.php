<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    // tambahkan baris ini
    protected $table = 'peminjamans';

    protected $fillable = [
        'user_id',
        'nama_peminjam',
        'nama_barang',
        'alat_olahraga_id',
        'jumlah_barang',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    public function item()
    {
        return $this->belongsTo(AlatOlahraga::class, 'alat_olahraga_id');
    }
}
