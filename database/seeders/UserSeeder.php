<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Store;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $all_stores = Store::get();

        foreach($all_stores as $store)
        {
            for($n = 1; $n <= 3; $n++)
            {
                User::create([
                    'name' => $store->name . '' . $n,
                    'email' => 'store' . $store->id . '_' . $n . '@example.com',
                    'password' => 'password', 
                    'store_id' => $store->id
                ]);
                
            }
        }
    }
}
