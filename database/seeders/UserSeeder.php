<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Supplier;
use App\Models\Operator;
use App\Models\Konsumen;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pelabuhanBatam = \App\Models\Pelabuhan::where('nama_pulau', 'Batam')->first();
        $pelabuhanNatuna = \App\Models\Pelabuhan::where('nama_pulau', 'Natuna')->first();

        // 1. Buat Data Profil (Supplier, Konsumen, Operator)
        $supplier = Supplier::create([
            'nama_umkm' => 'PT. Maju Sejahtera',
            'alamat' => 'Jl. Industri No.1, Batam',
            'nama_pic' => 'Budi Santoso',
            'no_hp_pic' => '081234567890',
            'kode_pelabuhan' => $pelabuhanBatam ? $pelabuhanBatam->kode_pelabuhan : null,
        ]);

        $konsumen = Konsumen::create([
            'nama_konsumen' => 'Toko Laris Natuna',
            'nama_pic_konsumen' => 'Ahmad',
            'kode_pelabuhan' => $pelabuhanNatuna ? $pelabuhanNatuna->kode_pelabuhan : null,
        ]);

        // Find a Pelabuhan for the operator (Karimun)
        $pelabuhanKarimun = \App\Models\Pelabuhan::where('nama_pulau', 'Karimun')->first();

        $operator = Operator::create([
            'nama_operator' => 'Operator Pelabuhan Karimun',
            'no_hp' => '08111222333',
            'kode_pelabuhan' => $pelabuhanKarimun ? $pelabuhanKarimun->kode_pelabuhan : null,
        ]);

        // 2. Buat Akun Users dan hubungkan dengan profil
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@kasalog.id',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
        ]);

        User::create([
            'name' => 'Staff / Konsumen',
            'email' => 'staff@kasalog.id',
            'password' => Hash::make('password'),
            'role' => 'staff', // atau konsumen
            'kode_konsumen' => $konsumen->kode_konsumen,
        ]);
    }
}
