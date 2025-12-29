<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        // Masukkan data kategori default
        DB::table('kategoris')->insert([
            ['nama_kategori' => 'Gaji',         'jenis' => 'pemasukan',   'deskripsi' => 'Pendapatan bulanan', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Makanan',      'jenis' => 'pengeluaran', 'deskripsi' => 'Makan sehari-hari', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Transportasi', 'jenis' => 'pengeluaran', 'deskripsi' => 'Bensin, Ojol, dll', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Hiburan',      'jenis' => 'pengeluaran', 'deskripsi' => 'Nonton, Jalan-jalan', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Tagihan',      'jenis' => 'pengeluaran', 'deskripsi' => 'Listrik, Air, Internet', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}   