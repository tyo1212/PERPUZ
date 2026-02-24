<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Transaksi;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bikin Admin
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'id_anggota' => null,
        ]);


        // 4. Bikin Buku
        $buku1 = Buku::create([
            'judul' => 'Pemrograman Web dengan Laravel',
            'pengarang' => 'John Doe',
            'penerbit' => 'Informatika',
            'tahun' => 2023,
        ]);

        $buku2 = Buku::create([
            'judul' => 'Dasar-Dasar PHP',
            'pengarang' => 'Jane Smith',
            'penerbit' => 'Andi Publisher',
            'tahun' => 2022,
        ]);

        Buku::create([
            'judul' => 'MySQL untuk Pemula',
            'pengarang' => 'Ahmad Zain',
            'penerbit' => 'Elex Media',
            'tahun' => 2021,
        ]);


    }
}