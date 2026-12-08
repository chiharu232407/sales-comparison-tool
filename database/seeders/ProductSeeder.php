<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['code' => '51001', 'name' => '通年敷布団', 'price' => 5000, 'sizes' => ['シングル', 'セミダブル', 'ダブル']],
            ['code' => '51002', 'name' => '通気性の良い敷布団', 'price' => 8000, 'sizes' => ['シングル', 'セミダブル', 'ダブル']],
            ['code' => '51003', 'name' => '腰を支える敷布団', 'price' => 8000, 'sizes' => ['シングル', 'セミダブル', 'ダブル']],
            ['code' => '51004', 'name' => 'ポケットコイル敷布団', 'price' => 10000, 'sizes' => ['シングル', 'セミダブル', 'ダブル']],
            ['code' => '33001', 'name' => '通年ラグ', 'price' => 5000, 'sizes' => ['5畳用', '7畳用', '10畳用']],
            ['code' => '33002', 'name' => '極厚ラグ', 'price' => 8000, 'sizes' => ['5畳用', '7畳用', '10畳用']],
            ['code' => '33003', 'name' => '冷感ラグ', 'price' => 8000, 'sizes' => ['5畳用', '7畳用', '10畳用']],
            ['code' => '33004', 'name' => '床暖房対応ラグ', 'price' => 10000, 'sizes' => ['5畳用', '7畳用', '10畳用']],
        ];

        foreach($items as $item)
        {
            foreach($item['sizes'] as $i => $sizeName)
            {
                Product::create(
                    [
                        'product_code' => $item['code'] . '0' .  ($i + 1),
                        'name' => $item['name'] . ' ' . $sizeName,
                        'unit_price' => $item['price'] + 5000 * ($i * 1)
                    ]
                );
            }
        }
    }
}
