<?php

namespace Database\Seeders;

use App\Models\InitialStock;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Store;



class InitialStockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $all_stores = Store::all();
        $all_products = Product::all();
        $ranges = ['大型' => [60,70], '中型' => [35,40], '小型' => [18,22]];

        foreach($all_stores as $store)
        {
            foreach($all_products as $product)
            {
                $range = $ranges[$store->size];

                InitialStock::create([
                    'store_id' => $store->id, 
                    'product_id' => $product->id,
                    'quantity' => rand($range[0],$range[1]),
                ]);
            }
        }
    }
}
