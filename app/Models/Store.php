<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = ['name', 'area', 'size'];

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

    public function outTransfers()
    {
        return $this->hasMany(Transfer::class, 'out_store_id');
    }

    public function inTransfers()
    {
        return $this->hasMany(Transfer::class, 'in_store_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
