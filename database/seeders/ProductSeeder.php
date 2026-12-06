<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    
    public function run(): void
    {
        $products = [
            [
                'name'        => 'Jepit Rambut Pita',
                'category'    => 'Jepit',
                'price'       => 15000,
                'color'       => 'pink',
                'description' => 'Jepit rambut bermotif pita dengan warna pastel yang mudah dipadukan.',
                'features'    => ['Bahan ringan', 'Jepitan kuat tidak mudah lepas', 'Cocok untuk harian'],
            ],
            [
                'name'        => 'Kalung Mutiara Mini',
                'category'    => 'Kalung',
                'price'       => 35000,
                'color'       => 'matcha',
                'description' => 'Kalung dengan mutiara imitasi berukuran kecil untuk tampilan simpel dan manis.',
                'features'    => ['Rantai tidak mudah berkarat', 'Panjang bisa disesuaikan', 'Nyaman dipakai seharian'],
            ],
            [
                'name'        => 'Gelang Manik Bunga',
                'category'    => 'Gelang',
                'price'       => 25000,
                'color'       => 'pink',
                'description' => 'Gelang manik dengan hiasan bunga kecil, elastis dan pas di berbagai ukuran pergelangan.',
                'features'    => ['Tali elastis', 'Warna matcha dan pink', 'Cocok jadi hadiah'],
            ],
            [
                'name'        => 'Cincin Set Minimalis',
                'category'    => 'Cincin',
                'price'       => 30000,
                'color'       => 'matcha',
                'description' => 'Satu set cincin tipis yang bisa dipakai bertumpuk atau satuan.',
                'features'    => ['Isi 12 cincin per set', 'Ukuran adjustable', 'Tampilan minimalis'],
            ],
            [
                'name'        => 'Anting Bulat Pastel',
                'category'    => 'Anting',
                'price'       => 20000,
                'color'       => 'pink',
                'description' => 'Anting bulat dengan warna pastel, ringan di telinga.',
                'features'    => ['Bahan nyaman di kulit', 'Ringan', 'Warna pastel'],
            ],
            [
                'name'        => 'Scrunchie Satin',
                'category'    => 'Ikat Rambut',
                'price'       => 12000,
                'color'       => 'matcha',
                'description' => 'Ikat rambut satin yang lembut dan tidak menarik rambut.',
                'features'    => ['Bahan satin halus', 'Elastis awet', 'Tersedia warna matcha dan pink'],
            ],
            [
                'name'        => 'Bandana Cantik',
                'category'    => 'Bandana',
                'price'       => 22000,
                'color'       => 'pink',
                'description' => 'Bandana kain tipis untuk gaya santai, bisa dipakai di rambut, leher, atau tas.',
                'features'    => ['Kain adem', 'Bisa dipakai banyak gaya', 'Mudah dicuci'],
            ],
            [
                'name'        => 'Gantungan Kunci Lucu',
                'category'    => 'Gantungan',
                'price'       => 10000,
                'color'       => 'matcha',
                'description' => 'Gantungan kunci bermotif lucu untuk tas, kunci, atau kunci motor.',
                'features'    => ['Ringan', 'Pengait kuat', 'Motif beragam'],
            ],
            [
                'name'        => 'Kacamata Fashion',
                'category'    => 'Kacamata',
                'price'       => 40000,
                'color'       => 'pink',
                'description' => 'Kacamata bergaya untuk pelengkap outfit, bingkai ringan dan nyaman.',
                'features'    => ['Bingkai ringan', 'Gaya kekinian', 'Cocok untuk foto'],
            ],
            [
                'name'        => 'Tas Selempang Mini',
                'category'    => 'Tas',
                'price'       => 55000,
                'color'       => 'matcha',
                'description' => 'Tas selempang kecil muat HP, dompet kecil, dan lip tint.',
                'features'    => ['Tali bisa diatur', 'Resleting rapi', 'Muat barang harian'],
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(
                ['slug' => Str::slug($p['name'])],
                [
                    'name'          => $p['name'],
                    'category'      => $p['category'],
                    'price'         => $p['price'],
                    'summary'       => $p['category'],
                    'description'   => $p['description'],
                    'features'      => $p['features'],
                    'color'         => $p['color'],
                ]
            );
        }
    }
}
