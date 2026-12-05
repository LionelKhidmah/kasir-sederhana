<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['BRG001', 'Beras 5 Kg', 65000, 20],
            ['BRG002', 'Minyak Goreng 1 L', 18000, 30],
            ['BRG003', 'Gula Pasir 1 Kg', 17000, 25],
            ['BRG004', 'Telur Ayam 1 Kg', 28000, 15],
            ['BRG005', 'Mie Instan', 3500, 100],
            ['BRG006', 'Air Mineral 600 ml', 4000, 48],
            ['BRG007', 'Kopi Sachet', 2000, 60],
            ['BRG008', 'Sabun Mandi', 4500, 3],
        ];
        foreach ($data as [$kode, $nama, $harga, $stok]) {
            Product::create(compact('kode', 'nama', 'harga', 'stok'));
        }
    }
}
