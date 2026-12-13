<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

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
        $product_stock = null;

        if($request->product_code)
        {
           $input = $this->product->where('product_code', $request->product_code)->first();

           if($input != null)//探した商品がちゃんとあった時
            {
            // 在庫数を表示する
            $store_id = Auth::user()->store_id;
            $initial_stock = $input->initialStocks()->where('store_id', $store_id)->sum('quantity');
            $arrival_sum = $input->arrivals()->where('store_id', $store_id)->sum('quantity');
            $sales_sum = $input->sales()->where('store_id', $store_id)->sum('quantity');
            $out_store_quantity = $input->transfers()->where('out_store_id', $store_id)->sum('quantity');
            $in_store_quantity = $input->transfers()->where('in_store_id', $store_id)->sum('quantity');
            $product_stock = $initial_stock + $arrival_sum - $sales_sum - $out_store_quantity + $in_store_quantity;
            }
            
        }

        

        return view('products.search')->with('request', $request)->with('input', $input)->with('product_stock', $product_stock);
    }


}
