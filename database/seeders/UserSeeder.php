<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $users = [
            // Admin
            ['name' => 'Administrator', 'username' => 'admin', 'password' => $password, 'role' => 'admin'],
            
            // Pimpinan
            ['name' => 'Pimpinan Institusi', 'username' => 'pimpinan', 'password' => $password, 'role' => 'pimpinan'],
            
            // Dosen
            ['name' => 'Dosen Satu', 'username' => 'dosen1', 'password' => $password, 'role' => 'dosen'],
            ['name' => 'Dosen Dua', 'username' => 'dosen2', 'password' => $password, 'role' => 'dosen'],
            ['name' => 'Dosen Tiga', 'username' => 'dosen3', 'password' => $password, 'role' => 'dosen'],
            
            // Mahasiswa
            ['name' => 'Mahasiswa Satu', 'username' => 'mahasiswa1', 'password' => $password, 'role' => 'mahasiswa'],
            ['name' => 'Mahasiswa Dua', 'username' => 'mahasiswa2', 'password' => $password, 'role' => 'mahasiswa'],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
