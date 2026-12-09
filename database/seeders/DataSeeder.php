<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DaftarBarang;

class DataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DaftarBarang::create([
            'nama_barang' => 'test',
            'kategori' => 'Perkakas',
            'spek' => 'TEST',
            'berat' => '10',
            'stok' => '20',
        ]);

        DaftarBarang::create([
            'nama_barang' => 'test2',
            'kategori' => 'Elektronik',
            'spek' => 'TEST2',
            'berat' => '5',
            'stok' => '10',
        ]);
    }
}
