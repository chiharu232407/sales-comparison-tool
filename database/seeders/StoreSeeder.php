<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Store;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


    public function run(): void
    {
        Store::create(['name' => '札幌中央店', 'area' => '北海道', 'size' => '大型']);
        Store::create(['name' => '旭川店', 'area' => '北海道', 'size' => '大型']);
        Store::create(['name' => '函館店', 'area' => '北海道', 'size' => '大型']);
        Store::create(['name' => '小樽店', 'area' => '北海道', 'size' => '中型']);
        Store::create(['name' => '千歳店', 'area' => '北海道', 'size' => '中型']);
        Store::create(['name' => '釧路店', 'area' => '北海道', 'size' => '中型']);
        Store::create(['name' => '北見店', 'area' => '北海道', 'size' => '中型']);
        Store::create(['name' => '苫小牧店', 'area' => '北海道', 'size' => '中型']);
        Store::create(['name' => '室蘭店', 'area' => '北海道', 'size' => '小型']);
        Store::create(['name' => '網走店', 'area' => '北海道', 'size' => '小型']);
    }

    
}
