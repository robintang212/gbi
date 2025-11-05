<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // pastikan ada kolom 'role' di tabel users (sudah kamu buat via migration)
        // Buat / update admin secara idempotent (tidak dobel)
        User::updateOrCreate(
            ['email' => 'admin@gbi.local'],
            [
                'name' => 'Admin GBI',
                'password' => Hash::make('password123'), // ganti nanti
                'role' => 'admin',
            ]
        );
    }
}
