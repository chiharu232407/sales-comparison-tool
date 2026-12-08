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

        foreach($all_stores as $store)
        {
            foreach($all_products as $product)
            {
                InitialStock::create([
                    'store_id' => $store->id, 
                    'product_id' => $product->id,
                    'quantity' => rand(10,30),
                ]);
            }
        }
    }
}
