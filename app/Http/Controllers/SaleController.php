<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;

class SaleController extends Controller
{
    private $sale;

    public function __construct(Sale $sale)
    {
       $this->sale = $sale;
    }

    public function confirm()
    {
        return view('sales.confirm');
    }
}
