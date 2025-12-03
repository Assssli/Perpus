<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Peminjaman extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['buku_id', 'anggota_id', 'user_id', 'tanggal_pinjam', 'tanggal_jatuh_tempo', 'status'];
    public function Buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class)->withTrashed();
    }
    public function Anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class)->withTrashed();
    }
    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }
}
