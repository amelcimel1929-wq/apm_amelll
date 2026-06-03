<?php

namespace Database\Seeders;

use App\Models\Users;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $dataNewadmin = [
            'id' => 'ADM001',
            'nik' => '12345678',
            'name' => 'cintazahra',
            'jenis_kelamin' => 'Perempuan',
            'alamat' => 'jawa barat',
            'no_telp' => '081234567890',
            'role' => 'admin',
            'email' => 'cintazahra@gmail.com',
            'password' => bcrypt('12345678'),
        ];
        Users::updateOrCreate(['email' => $dataNewadmin['email']], $dataNewadmin);

 
    }

}
