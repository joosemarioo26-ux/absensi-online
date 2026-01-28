<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'joosemarioo26@gmail.com'; // email baru

        if (!User::where('email', $email)->exists()) {
            User::create([
                'name' => 'jose davarel',
                'email' => $email,
                'password' => Hash::make('jo260826'), // password
                'role' => 'admin',
            ]);

            $this->command->info('Admin berhasil dibuat');
        } else {
            // Jika user sudah ada, ubah role menjadi admin
            User::where('email', $email)->update(['role' => 'admin']);
            $this->command->info('User sudah ada, role diubah menjadi admin');
        }
    }
}
