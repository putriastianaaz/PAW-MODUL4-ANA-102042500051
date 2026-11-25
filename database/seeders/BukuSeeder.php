<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Masukkan data contoh buku ke tabel buku
        Buku::create([
            'judul'        => 'Pemrograman Web Laravel',
            'penulis'      => 'Taylor Otwell',
            'penerbit'     => 'Informatika',
            'tahun_terbit' => 2023,
            'stok'         => 10,
            'cover'        => null, // Bisa diisi path string jika ada file fisik di storage/app/public/buku/
        ]);

        Buku::create([
            'judul'        => 'Sistem Enterprise dan ERP',
            'penulis'      => 'Andi Wijaya',
            'penerbit'     => 'Penerbit Andi',
            'tahun_terbit' => 2022,
            'stok'         => 5,
            'cover'        => null,
        ]);

        Buku::create([
            'judul'        => 'Perancangan Interaksi Pengguna',
            'penulis'      => 'Jakob Nielsen',
            'penerbit'     => 'Salemba Infotek',
            'tahun_terbit' => 2024,
            'stok'         => 8,
            'cover'        => null,
        ]);
    }
}