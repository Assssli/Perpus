<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetailPeminjaman extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['peminjaman_id', 'anggota_id', 'jumlah'];
    public function Peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class);
    }
    public function Anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }
}
