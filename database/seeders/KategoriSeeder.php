<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoriData = [
            ['nama' => 'Hoodie', 'deskripsi' => 'Jaket hoodie premium dengan design eksklusif'],
            ['nama' => 'Coach Jacket', 'deskripsi' => 'Jaket coach style yang trendy dan nyaman'],
            ['nama' => 'T-Shirt', 'deskripsi' => 'Kaos premium dengan bahan berkualitas tinggi'],
            ['nama' => 'Crewneck', 'deskripsi' => 'Sweater crewneck dengan desain minimalis'],
            ['nama' => 'Jacket', 'deskripsi' => 'Jaket regular dengan berbagai pilihan warna'],
            ['nama' => 'Pants', 'deskripsi' => 'Celana berkualitas dengan fitting sempurna'],
        ];

        foreach ($kategoriData as $kategori) {
            Kategori::create($kategori);
        }
    }
}
