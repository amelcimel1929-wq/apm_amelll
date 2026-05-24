<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Users extends Model
{
    protected $table = 'users';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'id',
        'nik',
        'name',
        'jenis_kelamin',
        'alamat',
        'no_telp',
        'role',
    ];

    public function pengaduans(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'masyarakat_id');
    }

    public function tanggapans(): HasMany
    {
        return $this->hasMany(Tanggapan::class, 'user_id');
    }
}
