<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengembalian extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pengembalian',
        'barang_id',
        'peminjaman_id',
        'tanggal_pengembalian',
        'status',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_pengembalian' => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }
}
