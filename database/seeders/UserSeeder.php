<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Hapus data lama
        User::whereIn('role', ['rt', 'kelurahan'])->delete();

        // Akun RT 038/000 Simpang Rimbo
        User::create([
            'name' => 'Ketua RT 038',
            'email' => 'rt038@simpangrimbo.id',
            'password' => Hash::make('rt038simpang'),
            'role' => 'rt',
            'rt' => '038',
            'rw' => '000',
            'kelurahan' => 'Simpang Rimbo',
            'phone' => '081234567890',
            'alamat' => 'Kantor RT 038 RW 000, Simpang Rimbo'
        ]);

        // Akun Kelurahan Simpang Rimbo
        User::create([
            'name' => 'Lurah Simpang Rimbo',
            'email' => 'kelurahan@simpangrimbo.id',
            'password' => Hash::make('kelurahan2024'),
            'role' => 'kelurahan',
            'rt' => null,
            'rw' => null,
            'kelurahan' => 'Simpang Rimbo',
            'phone' => '021234567890',
            'alamat' => 'Kantor Kelurahan Simpang Rimbo'
        ]);

        // Contoh akun warga untuk testing (OPSIONAL)
        User::updateOrCreate(
            ['email' => 'azizzel027@gmail.com'],
            [
                'name' => 'AZIZ EFFENDI LUBIS',
                'password' => Hash::make('password123'),
                'role' => 'warga',
                'rt' => '038',
                'rw' => '000',
                'kelurahan' => 'Simpang Rimbo',
                'phone' => '081234567899',
                'alamat' => 'Simpang Rimbo, RT 038/000'
            ]
        );
    }
}