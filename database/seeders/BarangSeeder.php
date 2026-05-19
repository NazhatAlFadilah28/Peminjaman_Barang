<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangs = [
            [
                'nama_barang' => 'Papan Tulis',
                'stok' => 10,
            ],
            [
                'nama_barang' => 'Buku Cerita',
                'stok' => 50,
            ],
            [
                'nama_barang' => 'Laptop LAB',
                'stok' => 5,
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::create($barang);
        }
    }
}
