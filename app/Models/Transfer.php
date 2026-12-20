<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    protected $fillable = ['out_store_id', 'in_store_id', 'product_id', 'transfer_date', 'quantity'];

    public function outStore()
    {
        return $this->belongsTo(Store::class, 'out_store_id');
    }

    public function inStore()
    {
        return $this->belongsTo(Store::class, 'in_store_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
