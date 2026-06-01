<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * @return void
     */
    
    public function run(): void
    {
        // User::factory(10)->create();
        $dataNewAdmin = [
            'nik' => '1234567890',
            'name' => 'dapit',
            'jeniskelamin' => 'Laki-laki',
            'alamat' => 'Jl. dapit no.1',
            'no_telp' => '085723780454',
            'role' => 'Admin',
            'email' => 'dapit@gmail.com',
            'password' => bcrypt('dapit123')

        ];

        User::create($dataNewAdmin);
    }
}
