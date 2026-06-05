<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {

        // Menggunakan Model agar password ter-hash otomatis via callback
        $userModel = new \App\Models\UserModel();
        
        $users = [
            [
                'nama'       => 'Administrator',
                'email'      => 'admin@sigap.id',
                'password'   => 'admin123',  // Plain text - akan di-hash otomatis oleh Model
                'role'       => 'admin',
                'no_telepon' => '081234567890',
                'alamat'     => 'Jl. Sudirman No. 1, Padang',
            ],
            [
                'nama'       => 'Budi Santoso',
                'email'      => 'budi@example.com',
                'password'   => 'donatur123',  // Plain text - akan di-hash otomatis oleh Model
                'role'       => 'donatur',
                'no_telepon' => '081234567891',
                'alamat'     => 'Jl. Ahmad Yani No. 10, Padang',
            ],
            [
                'nama'       => 'Siti Aminah',
                'email'      => 'siti@example.com',
                'password'   => 'donatur123',  // Plain text - akan di-hash otomatis oleh Model
                'role'       => 'donatur',
                'no_telepon' => '081234567892',
                'alamat'     => 'Jl. Diponegoro No. 5, Padang',
            ],
            [
                'nama'       => 'Ahmad Penerima',
                'email'      => 'penerima@sigap.id',
                'password'   => 'penerima123',  // Plain text - akan di-hash otomatis oleh Model
                'role'       => 'penerima',
                'no_telepon' => '081234567893',
                'alamat'     => 'Jl. Veteran No. 15, Padang',
            ],
        ];

        // Insert satu per satu agar callback hashPassword ter-trigger
        foreach ($users as $user) {
            $userModel->insert($user);
        }
    }
}
