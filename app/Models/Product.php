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
}
