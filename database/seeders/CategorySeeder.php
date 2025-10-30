<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'nama_kategori' => 'Action Figure',
                'deskripsi' => 'Mainan action figure dari berbagai karakter superhero, anime, dan film populer'
            ],
            [
                'nama_kategori' => 'Boneka & Plush',
                'deskripsi' => 'Berbagai jenis boneka lembut dan mainan plush untuk anak-anak'
            ],
            [
                'nama_kategori' => 'Puzzle & Brain Games',
                'deskripsi' => 'Mainan edukatif puzzle dan permainan asah otak untuk semua usia'
            ],
            [
                'nama_kategori' => 'Robot & Transformers',
                'deskripsi' => 'Mainan robot canggih dan transformers yang bisa berubah bentuk'
            ],
            [
                'nama_kategori' => 'Lego & Building Blocks',
                'deskripsi' => 'Mainan bongkar pasang untuk melatih kreativitas dan imajinasi'
            ],
            [
                'nama_kategori' => 'Remote Control',
                'deskripsi' => 'Mainan dengan kendali jarak jauh seperti mobil RC, drone, dan helikopter'
            ],
            [
                'nama_kategori' => 'Board Game',
                'deskripsi' => 'Permainan papan seru untuk dimainkan bersama keluarga dan teman'
            ],
            [
                'nama_kategori' => 'Mainan Edukatif',
                'deskripsi' => 'Mainan yang mendukung pembelajaran dan perkembangan anak'
            ],
            [
                'nama_kategori' => 'Die Cast & Kendaraan',
                'deskripsi' => 'Miniatur kendaraan dari bahan die cast berkualitas tinggi'
            ],
            [
                'nama_kategori' => 'Outdoor & Sports Toys',
                'deskripsi' => 'Mainan untuk aktivitas luar ruangan dan olahraga'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}