<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    protected $fillable = ['product_code','name','unit_price'];

    public function arrivals()
    {
        return $this->hasMany(Arrival::class);
    }

    public function initialStocks()
    {
        return $this->hasMany(InitialStock::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class);
    }

    public function stock($store_id)
    {
        $initial_stock = $this->initialStocks()->where('store_id', $store_id)->sum('quantity');
        $arrival_sum = $this->arrivals()->where('store_id', $store_id)->sum('quantity');
        $sales_sum = $this->sales()->where('store_id', $store_id)->sum('quantity');
        $out_store_quantity = $this->transfers()->where('out_store_id', $store_id)->sum('quantity');
        $in_store_quantity = $this->transfers()->where('in_store_id', $store_id)->sum('quantity');

       return $initial_stock + $arrival_sum - $sales_sum - $out_store_quantity + $in_store_quantity;
    }
}
