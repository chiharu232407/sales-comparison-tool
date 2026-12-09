<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\Product;
use App\Models\Sale;

class SaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $all_stores = Store::get();
        $all_products = Product::get();

        $start = now()->startOfWeek()->subWeeks(6);
        $end = now()->startOfWeek()->subDay();
        $ranges =['大型' => [5, 10],'中型' => [1, 7],'小型' => [0, 4],];

        for($date = $start->copy(); $date->lte($end); $date->addDay())
        {
            foreach($all_stores as $store)
            {
                foreach($all_products as $product)
                {
                    $range = $ranges[$store->size];

                    Sale::create([
                                    'store_id' => $store->id,
                                    'product_id' => $product->id,
                                    'sale_date' => $date->toDateString(),
                                    'quantity' => rand($range[0], $range[1])
                                ]);
                }
            }
        }
    }
}
