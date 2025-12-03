<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengembalian extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['peminjaman_id', 'tanggal_kembali', 'denda'];
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }
    public function buku()
    {
        return $this->peminjaman->buku();
    }
    public function anggota()
    {
        return $this->peminjaman->anggota();
    }
}
