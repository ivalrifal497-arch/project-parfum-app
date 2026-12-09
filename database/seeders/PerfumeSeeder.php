<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Perfume;

class PerfumeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Missdior',        'segar soft elegan',  50000,  '50 ml',  'wanita', 'missdior.jpg'],
            ['diorsauvage',     'seger kalem/elegan', 35000,  '30 ml',  'Man',    'diorsauvage.jpg'],
            ['acquagio',        'Citrus',             35000,  '30 ml',  'Unisex', 'acquagio.jpg'],
            ['bleudechanel',   'Fresh',              55000,  '50 ml',  'Men',    'bleudechanel.jpg'],
            ['chancechanel',    'Amber',              55000,  '50 ml',  'Unisex', 'chancechanel.jpg'],
            ['cocochanel',      'Floral',             45000,  '30 ml',  'Women',  'cocochanel.jpg'],
            ['jimmychoo',       'Leather',            550000, '50 ml',  'Men',    'jimmychoo.jpg'],
            ['tomford',         'Sweet',              95000,  '100 ml', 'Unisex', 'tomford.jpg'],
            ['versace',          'Green',              50000,  '50 ml',  'Unisex', 'versace.jpg'],
            ['yvessaintlaurent', 'Musk',               50000,  '50 ml',  'Unisex', 'yvessaintlaurent.jpg'],
        ];

        foreach ($data as $item) {
            Perfume::updateOrCreate(
                ['name' => $item[0]],
                [
                    'brand'       => 'Parfume Atelier',
                    'category'    => $item[1],
                    'price'       => $item[2],
                    'volume'      => $item[3],
                    'gender'      => $item[4],
                    'description' => 'Parfum pilihan dengan aroma '
                        . strtolower($item[1])
                        . ' yang elegan.',
                    'image_url'   => '/images/' . rawurlencode($item[5]),
                ]
            );
        }
    }
}