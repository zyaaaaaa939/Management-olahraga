<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlatOlahraga extends Model
{
    protected $fillable = [
        'nama_barang','status_barang','gambar_barang','jumlah_barang'
    ];

    public function peminjamans() {
        return $this->hasMany(Peminjaman::class);
    }

    public function scopeTersedia($q) {
        return $q->where('status_barang','tersedia')->where('jumlah_barang','>',0);
    }
}
