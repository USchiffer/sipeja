<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrator SIPEJA',
                'email' => 'admin@sipeja.id',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'rw' => null,
                'phone' => '081234567890',
                'is_active' => true,
            ],
            [
                'name' => 'H. Ahmad Dahlan',
                'email' => 'bendahara@sipeja.id',
                'password' => Hash::make('password'),
                'role' => 'bendahara',
                'rw' => null,
                'phone' => '081234567891',
                'is_active' => true,
            ],
            [
                'name' => 'Ustadz Mansur',
                'email' => 'petugas@sipeja.id',
                'password' => Hash::make('password'),
                'role' => 'petugas',
                'rw' => null,
                'phone' => '081234567892',
                'is_active' => true,
            ],
            [
                'name' => 'Bpk. Suherman (Ketua RW 03)',
                'email' => 'ketuarw03@sipeja.id',
                'password' => Hash::make('password'),
                'role' => 'ketua_rw',
                'rw' => '03',
                'phone' => '081234567893',
                'is_active' => true,
            ],
            [
                'name' => 'Bpk. Rahmat (Ketua RW 05)',
                'email' => 'ketuarw05@sipeja.id',
                'password' => Hash::make('password'),
                'role' => 'ketua_rw',
                'rw' => '05',
                'phone' => '081234567894',
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
