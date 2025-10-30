<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;
use Faker\Factory as Faker;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $suppliers = [
            [
                'nama_supplier' => 'PT Mainan Ceria Indonesia',
                'kontak' => '021-5551234',
                'email' => 'info@mainanceria.co.id',
                'alamat' => 'Jl. Industri Raya No. 45, Jakarta Utara'
            ],
            [
                'nama_supplier' => 'CV Toys Kingdom Nusantara',
                'kontak' => '022-7778899',
                'email' => 'sales@toyskingdom.com',
                'alamat' => 'Jl. Setiabudhi No. 128, Bandung'
            ],
            [
                'nama_supplier' => 'PT Dunia Anak Bahagia',
                'kontak' => '031-5443210',
                'email' => 'contact@duniaanak.co.id',
                'alamat' => 'Jl. Raya Darmo No. 88, Surabaya'
            ],
            [
                'nama_supplier' => 'UD Sumber Mainan Jaya',
                'kontak' => '0274-889900',
                'email' => 'sumbermainan@gmail.com',
                'alamat' => 'Jl. Malioboro No. 56, Yogyakarta'
            ],
            [
                'nama_supplier' => 'PT Happy Kids Toys Distributor',
                'kontak' => '021-8889977',
                'email' => 'distributor@happykids.id',
                'alamat' => 'Jl. Gatot Subroto Kav. 32, Jakarta Selatan'
            ],
            [
                'nama_supplier' => 'CV Mainan Edukatif Prima',
                'kontak' => '024-6677889',
                'email' => 'prima.edu@yahoo.com',
                'alamat' => 'Jl. Pemuda No. 142, Semarang'
            ],
            [
                'nama_supplier' => 'PT Toko Mainan Internasional',
                'kontak' => '061-4455667',
                'email' => 'international@tokomainan.com',
                'alamat' => 'Jl. Asia No. 99, Medan'
            ],
            [
                'nama_supplier' => 'UD Aneka Mainan Sejahtera',
                'kontak' => '0341-776655',
                'email' => 'anekamainan@outlook.com',
                'alamat' => 'Jl. Veteran No. 234, Malang'
            ],
            [
                'nama_supplier' => 'PT Kids Paradise Wholesale',
                'kontak' => '021-3334455',
                'email' => 'wholesale@kidsparadise.co.id',
                'alamat' => 'Jl. Mangga Dua Raya No. 188, Jakarta Pusat'
            ],
            [
                'nama_supplier' => 'CV Fun Toys Indonesia',
                'kontak' => '0251-887766',
                'email' => 'info@funtoys.id',
                'alamat' => 'Jl. Pajajaran No. 78, Bogor'
            ],
            [
                'nama_supplier' => 'PT Global Toys Import',
                'kontak' => '021-9998877',
                'email' => 'import@globaltoys.com',
                'alamat' => 'Jl. Pluit Raya No. 45, Jakarta Utara'
            ],
            [
                'nama_supplier' => 'UD Berkah Mainan Anak',
                'kontak' => '0411-665544',
                'email' => 'berkahmainan@gmail.com',
                'alamat' => 'Jl. A.P. Pettarani No. 67, Makassar'
            ],
            [
                'nama_supplier' => 'CV Smart Kids Distributor',
                'kontak' => '0361-443322',
                'email' => 'distributor@smartkids.id',
                'alamat' => 'Jl. Sunset Road No. 123, Bali'
            ],
            [
                'nama_supplier' => 'PT Mainan Pintar Nusantara',
                'kontak' => '0343-998877',
                'email' => 'nusantara@mainanpintar.com',
                'alamat' => 'Jl. Raya Pasuruan No. 88, Pasuruan'
            ],
            [
                'nama_supplier' => 'UD Karya Mainan Kreatif',
                'kontak' => '0271-776688',
                'email' => 'karyakreatif@yahoo.co.id',
                'alamat' => 'Jl. Slamet Riyadi No. 145, Solo'
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}