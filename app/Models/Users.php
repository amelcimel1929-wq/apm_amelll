<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Users extends Authenticatable
{
    protected $table = 'users';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nik',
        'jenis_kelamin',
        'alamat',
        'role',
        'no_telp'
    
    ];

    protected $hidden = [
        'password',
        'remember_token',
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
