<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Store;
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
        $sales_ave = null;
        $sales_per_week = null;
        $selected_sales_per_week = null;
        $selected_store_ave = null;
        $same_size_ave = null;
        $week_labels = null;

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

            // 直近４週の平均週販を出す
            $start = now()->startOfWeek()->subWeek(4);
            $end = now()->startOfWeek()->subDay();

            $sales_ave = Sale::where('store_id', $store_id)->where('product_id', $input->id)->whereBetween('sale_date', [$start, $end])->sum('quantity') / 4;

            // 直近４週の個別の週販（推移）を出す
            $sales_per_week = [];
            $week_labels = [];

            for($date = $start->copy();$date->lte($end);$date->addWeek())
            {
                $sales_per_week[] = Sale::where('store_id', $store_id)->where('product_id', $input->id)->whereBetween('sale_date', [$date->copy()->toDateString(), $date->copy()->addDays(6)->toDateString()])->sum('quantity'); 
                $week_labels[] = $date->format('m/d');
            }
            
            // 直近４週の他店の個別の週販（推移）を出す。
            
            $all_stores = Store::where('id', '!=', $store_id)->get();//自店以外の全店を取る
            $selected_sales_per_week = [];
            $selected_store_ave = [];
            $same_size_sum = 0;//同規模の合計
            $same_size_store = 0;//同規模店の店数
            $store_size = Auth::user()->store->size;//同規模店であることを示す
            $store_area = Auth::user()->store->area;

            foreach($all_stores as $store)
            {   
                $one_store = [];

                for($date = $start->copy();$date->lte($end);$date->addWeek())
                {
                    $one_store[] = Sale::where('store_id', $store->id)->where('product_id', $input->id)->whereBetween('sale_date', [$date->copy()->toDateString(), $date->copy()->addDays(6)->toDateString()])->sum('quantity');  
                }      

                $selected_sales_per_week [$store->name] = $one_store;

                // 自店での出し方L49と同じやり方
                $selected_store_ave[$store->name] = Sale::where('store_id', $store->id)->where('product_id', $input->id)->whereBetween('sale_date', [$start, $end])->sum('quantity')/4;

                if($store->size == $store_size &&  $store->area == $store_area)
                {
                    $same_size_sum += $selected_store_ave[$store->name];
                    $same_size_store++;
                }

            }
            if($same_size_store > 0)
            {
                $same_size_ave = $same_size_sum / $same_size_store;
            }
               
           }            
        }
        return view('products.search')->with('request', $request)->with('input', $input)->with('product_stock', $product_stock)->with('sales_ave', $sales_ave)->with('sales_per_week', $sales_per_week)->with('selected_sales_per_week', $selected_sales_per_week)->with('selected_store_ave', $selected_store_ave)->with('same_size_ave', $same_size_ave)->with('week_labels', $week_labels);
    }


}
