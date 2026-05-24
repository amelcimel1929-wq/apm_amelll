<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengaduan extends Model
{
    protected $fillable = [
        'masyarakat_id',
        'kategory_id',
        'tgl_pengaduan',
        'isi_laporan',
        'foto',
        'status',
    ];

    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(Users::class, 'masyarakat_id');
    }

    public function kategory(): BelongsTo
    {
        return $this->belongsTo(KategoryPengaduan::class, 'kategory_id');
    }

    public function tanggapans(): HasMany
    {
        return $this->hasMany(Tanggapan::class, 'pengaduan_id');
    }
}
