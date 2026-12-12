<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /** Hanya akun Admin yang dibuat seeder (BR-14). Student mendaftar sendiri lewat halaman Daftar. */
    public function run(): void
    {
        User::create(['name' => 'Admin ECOSPHERE', 'email' => 'admin@ecosphere.test', 'password' => 'Admin12345', 'role' => 'admin']);
    }
}
