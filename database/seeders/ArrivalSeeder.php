<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Store;
use App\Models\Arrival;
use App\Models\Sale;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArrivalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $all_stores = Store::all();
        $all_products = Product::all();

        $start = now()->startOfWeek()->subWeeks(6);
        $end = now()->startOfWeek()->subDay();

        for($date = $start->copy()->addWeek();$date->lte($end);$date->addWeek())
        {
            foreach($all_stores as $store)
            {
                foreach($all_products as $product)
                {
                    $sales_sum = Sale::where('store_id', $store->id)->where('product_id', $product->id)->whereBetween('sale_date', [$date->copy()->subWeek()->toDateString(), $date->copy()->subDay()->toDateString()])->sum('quantity');

                    Arrival::create([
                        'store_id' => $store->id,
                        'product_id' => $product->id,
                        'arrival_date' => $date->toDateString(),
                        'quantity' => $sales_sum
                    ]);
                }
            }
        }
    }
}
