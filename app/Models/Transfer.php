<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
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
