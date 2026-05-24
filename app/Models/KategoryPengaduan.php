<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoryPengaduan extends Model
{
    protected $table = 'kategory_pengaduans';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function pengaduans(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'kategory_id');
    }
}
