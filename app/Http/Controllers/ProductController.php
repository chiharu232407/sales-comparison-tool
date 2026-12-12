<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    private $product;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    public function search(Request $request)
    {
        $input = null;

        if($request->product_code)
        {
           $input = $this->product->where('product_code', $request->product_code)->first();
        }

        return view('products.search')->with('request', $request)->with('input', $input);
    }
}
