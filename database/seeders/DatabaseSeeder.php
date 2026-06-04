<?php

namespace Database\Seeders;

use App\Models\Users;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Users::firstOrCreate(
            ['email' => 'cintazahra@gmail.com'],
            [
                'id'            => 'ADM001',
                'nik'           => '12345678',
                'name'          => 'cintazahra',
                'jenis_kelamin' => 'Perempuan',
                'alamat'        => 'jawa barat',
                'no_telp'       => '081234567890',
                'role'          => 'admin',
                'password'      => bcrypt('12345678'),
            ]
        );
    }
}
