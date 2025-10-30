<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Toy;

class ToySeeder extends Seeder
{
    public function run(): void
    {
        $toys = [
            // Action Figures (1-5)
            [
                'nama_mainan' => 'Marvel Avengers Iron Man Mark 50',
                'category_id' => 1,
                'supplier_id' => 1,
                'harga' => 450000,
                'stok' => 25,
                'deskripsi' => 'Action figure Iron Man dengan 30 titik artikulasi dan aksesoris lengkap',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Transformers Optimus Prime Leader Class',
                'category_id' => 4,
                'supplier_id' => 2,
                'harga' => 850000,
                'stok' => 12,
                'deskripsi' => 'Robot transformer ukuran besar yang dapat berubah bentuk',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Gundam RG 1/144 Wing Zero Custom',
                'category_id' => 1,
                'supplier_id' => 11,
                'harga' => 325000,
                'stok' => 18,
                'deskripsi' => 'Model kit Gundam dengan detail tinggi untuk dirakit',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'DC Justice League Superman Figure',
                'category_id' => 1,
                'supplier_id' => 3,
                'harga' => 380000,
                'stok' => 22,
                'deskripsi' => 'Figure Superman dengan cape kain dan stand display',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Star Wars Black Series Darth Vader',
                'category_id' => 1,
                'supplier_id' => 9,
                'harga' => 520000,
                'stok' => 8,
                'deskripsi' => 'Darth Vader dengan lightsaber dan efek suara',
                'foto' => 'default.jpg'
            ],

            // Boneka & Plush (6-10)
            [
                'nama_mainan' => 'Boneka Barbie Fashionista',
                'category_id' => 2,
                'supplier_id' => 5,
                'harga' => 285000,
                'stok' => 35,
                'deskripsi' => 'Boneka Barbie dengan pakaian fashion terkini dan aksesoris',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Teddy Bear Giant 1 Meter',
                'category_id' => 2,
                'supplier_id' => 4,
                'harga' => 650000,
                'stok' => 15,
                'deskripsi' => 'Boneka beruang raksasa dengan bulu halus dan lembut',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Hello Kitty Plush Doll',
                'category_id' => 2,
                'supplier_id' => 13,
                'harga' => 175000,
                'stok' => 45,
                'deskripsi' => 'Boneka Hello Kitty original Sanrio',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Pokemon Pikachu Stuffed Toy',
                'category_id' => 2,
                'supplier_id' => 11,
                'harga' => 195000,
                'stok' => 38,
                'deskripsi' => 'Boneka Pikachu dengan suara khas Pokemon',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Disney Frozen Elsa Doll',
                'category_id' => 2,
                'supplier_id' => 5,
                'harga' => 310000,
                'stok' => 28,
                'deskripsi' => 'Boneka Elsa dengan gaun berkilau dan mahkota',
                'foto' => 'default.jpg'
            ],

            // Lego & Building Blocks (11-15)
            [
                'nama_mainan' => 'Lego City Fire Station 60320',
                'category_id' => 5,
                'supplier_id' => 1,
                'harga' => 1250000,
                'stok' => 10,
                'deskripsi' => 'Set Lego stasiun pemadam kebakaran dengan 985 pieces',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Lego Technic Porsche 911 GT3',
                'category_id' => 5,
                'supplier_id' => 9,
                'harga' => 2850000,
                'stok' => 5,
                'deskripsi' => 'Model Lego Technic dengan sistem mekanik kompleks',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Mega Bloks Building Blocks 200 pcs',
                'category_id' => 5,
                'supplier_id' => 6,
                'harga' => 425000,
                'stok' => 32,
                'deskripsi' => 'Balok bangunan untuk anak usia 3+ tahun',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Lego Creator 3in1 Mighty Dinosaurs',
                'category_id' => 5,
                'supplier_id' => 1,
                'harga' => 685000,
                'stok' => 16,
                'deskripsi' => 'Set Lego yang bisa dibuat 3 model dinosaurus berbeda',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Lego Star Wars Millennium Falcon',
                'category_id' => 5,
                'supplier_id' => 11,
                'harga' => 3500000,
                'stok' => 3,
                'deskripsi' => 'Set Lego Ultimate Collector Series dengan 7500+ pieces',
                'foto' => 'default.jpg'
            ],

            // Remote Control (16-20)
            [
                'nama_mainan' => 'RC Car Monster Truck 4WD',
                'category_id' => 6,
                'supplier_id' => 2,
                'harga' => 750000,
                'stok' => 14,
                'deskripsi' => 'Mobil RC off-road dengan 4 wheel drive dan baterai rechargeable',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'DJI Tello Mini Drone',
                'category_id' => 6,
                'supplier_id' => 11,
                'harga' => 1450000,
                'stok' => 7,
                'deskripsi' => 'Mini drone dengan kamera HD dan stabilisasi otomatis',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'RC Helicopter 3.5 Channel',
                'category_id' => 6,
                'supplier_id' => 10,
                'harga' => 485000,
                'stok' => 19,
                'deskripsi' => 'Helikopter RC indoor dengan gyro stabilizer',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'RC Boat Speed Racing',
                'category_id' => 6,
                'supplier_id' => 2,
                'harga' => 625000,
                'stok' => 11,
                'deskripsi' => 'Perahu RC anti air dengan kecepatan tinggi',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'RC Excavator Construction Truck',
                'category_id' => 6,
                'supplier_id' => 8,
                'harga' => 895000,
                'stok' => 9,
                'deskripsi' => 'Truk excavator RC dengan fungsi menggali realistis',
                'foto' => 'default.jpg'
            ],

            // Puzzle & Brain Games (21-23)
            [
                'nama_mainan' => 'Puzzle 3D Tower Bridge London',
                'category_id' => 3,
                'supplier_id' => 6,
                'harga' => 385000,
                'stok' => 24,
                'deskripsi' => 'Puzzle 3D dengan 216 pieces membentuk Tower Bridge',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Rubik Cube 3x3 Speed Cube',
                'category_id' => 3,
                'supplier_id' => 14,
                'harga' => 125000,
                'stok' => 65,
                'deskripsi' => 'Rubik cube profesional dengan corner cutting smooth',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Jigsaw Puzzle 1000 Pieces Landscape',
                'category_id' => 3,
                'supplier_id' => 6,
                'harga' => 165000,
                'stok' => 42,
                'deskripsi' => 'Puzzle gambar pemandangan alam dengan kualitas cetak tinggi',
                'foto' => 'default.jpg'
            ],

            // Board Games (24-26)
            [
                'nama_mainan' => 'Monopoly Classic Indonesia Edition',
                'category_id' => 7,
                'supplier_id' => 5,
                'harga' => 285000,
                'stok' => 31,
                'deskripsi' => 'Permainan Monopoly dengan nama kota-kota di Indonesia',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'UNO Card Game Original',
                'category_id' => 7,
                'supplier_id' => 7,
                'harga' => 85000,
                'stok' => 78,
                'deskripsi' => 'Kartu UNO original Mattel untuk 2-10 pemain',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Jenga Classic Wooden Tower',
                'category_id' => 7,
                'supplier_id' => 10,
                'harga' => 195000,
                'stok' => 48,
                'deskripsi' => 'Permainan susun balok kayu Jenga 54 pieces',
                'foto' => 'default.jpg'
            ],

            // Die Cast (27-28)
            [
                'nama_mainan' => 'Hot Wheels Monster Trucks Mega Wrex',
                'category_id' => 9,
                'supplier_id' => 3,
                'harga' => 165000,
                'stok' => 55,
                'deskripsi' => 'Hot Wheels monster truck dengan desain unik',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Tomica Die Cast Bus Transjakarta',
                'category_id' => 9,
                'supplier_id' => 15,
                'harga' => 145000,
                'stok' => 36,
                'deskripsi' => 'Miniatur bus Transjakarta skala 1:64 detail akurat',
                'foto' => 'default.jpg'
            ],

            // Outdoor & Mainan Edukatif (29-30)
            [
                'nama_mainan' => 'Scooter Anak 3 Roda LED Light',
                'category_id' => 10,
                'supplier_id' => 12,
                'harga' => 575000,
                'stok' => 21,
                'deskripsi' => 'Skuter anak dengan lampu LED di roda dan tinggi adjustable',
                'foto' => 'default.jpg'
            ],
            [
                'nama_mainan' => 'Educational Alphabet Learning Board',
                'category_id' => 8,
                'supplier_id' => 6,
                'harga' => 235000,
                'stok' => 44,
                'deskripsi' => 'Papan belajar interaktif dengan suara untuk mengenal huruf dan angka',
                'foto' => 'default.jpg'
            ],
        ];

        foreach ($toys as $toy) {
            Toy::create($toy);
        }
    }
}