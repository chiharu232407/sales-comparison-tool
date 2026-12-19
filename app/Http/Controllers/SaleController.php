<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use App\Models\Sale;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    private $sale;

    public function __construct(Sale $sale)
    {
       $this->sale = $sale;
    }

    public function confirm(Request $request)
    {
        $store_id = Auth::user()->store_id; 
        $start = now()->startOfWeek()->subWeek(4);
        $end = now()->startOfWeek()->subDay();

        // 昨日、先週、今月の比較画面のための期間を定義している。
        if($request->tab == 'yesterday')
        {
            $from = now()->subDay();
            $to = now()->subDay();
        }
        elseif($request->tab == 'week')
        {
            $from = now()->startOfWeek()->subWeeks(1);
            $to = now()->startOfWeek()->subDay();
        }
        elseif($request->tab == 'month')
        {
            $from = now()->startOfMonth();
            $to = now()->subDay();
        }

        $store_size = Auth::user()->store->size;
        $store_area = Auth::user()->store->area;
        $week_labels = [];       
        $dif = 0; 
        $warning = null;
        
        
        $all_products = Product::all();
        $all_stores = Store::where('id', '!=', $store_id)->get();

        for($date = $start->copy();$date->lte($end);$date->addWeek())
        {
            $week_labels[] = $date->format('m/d');
        }

        // 比較の5つのタブのうち昨日、先週、今月の分は前半のifで後半のelse以下で同規模比較とエリア比較をする
        if($request->tab == 'yesterday' || $request->tab == 'week'|| $request->tab == 'month')
        {
            foreach($all_products as $product)
            {
                $sale_quantities = Sale::where('store_id', $store_id)->where('product_id', $product->id)->whereBetween('sale_date', [$from->toDateString(), $to->toDateString()])->sum('quantity');

                $sales_amount = $sale_quantities * $product->unit_price;

                $initial_stock = $product->initialStocks()->where('store_id', $store_id)->sum('quantity');
                $arrival_sum = $product->arrivals()->where('store_id', $store_id)->sum('quantity');
                $sales_sum = $product->sales()->where('store_id', $store_id)->sum('quantity');
                $out_store_quantity = $product->transfers()->where('out_store_id', $store_id)->sum('quantity');
                $in_store_quantity = $product->transfers()->where('in_store_id', $store_id)->sum('quantity');

                $product_stock = $initial_stock + $arrival_sum - $sales_sum - $out_store_quantity + $in_store_quantity;

                $row = [
                    'product' => $product,
                    'sales_quantities' => $sale_quantities,
                    'sales' => $sales_amount,
                    'stocks' => $product_stock,
                ];

                $rows[] = $row;
            }
            $rows = collect($rows)->sortByDesc('sales');
        }
        else
        {
            foreach($all_products as $product)
            {
                $sales_ave = Sale::where('store_id', $store_id)->where('product_id', $product->id)->whereBetween('sale_date', [$start, $end])->sum('quantity') / 4;

                $sales_per_week = [];
                $selected_store_ave = [];
                $same_size_sum = 0;//同規模の合計
                $same_size_store = 0;//同規模店の店数
                $same_size_ave = null;


                $same_area_store = 0;//同エリアの店の数
                $same_area_sum = 0;//同エリアの合計
                $same_area_ave = null;
                


                for($date = $start->copy();$date->lte($end);$date->addWeek())
                {
                    $sales_per_week[] = Sale::where('store_id', $store_id)->where('product_id', $product->id)->whereBetween('sale_date', [$date->copy()->toDateString(), $date->copy()->addDays(6)->toDateString()])->sum('quantity'); 
                    
                    // $selected_store_ave [] =Sale::where('store_id', $store_id)->where('product_id', $product->id)->whereBetween('sale_date', [$start, $end])->sum('quantity')/4;
                }

                foreach($all_stores as $store)
                {
                    $selected_store_ave[$store->name] = Sale::where('store_id', $store->id)->where('product_id', $product->id)->whereBetween('sale_date', [$start, $end])->sum('quantity')/4;

                    if($store->size == $store_size && $store->area ==$store_area)
                    {
                        $same_size_sum += $selected_store_ave[$store->name];
                        $same_size_store ++;
                    }

                    if($store->area == $store_area)
                    {
                        $same_area_sum += $selected_store_ave[$store->name];
                        $same_area_store ++;
                    }
                }

                if($same_size_store > 0)
                {
                    $same_size_ave = $same_size_sum / $same_size_store;
                }

                if($same_area_store > 0)
                {
                    $same_area_ave = $same_area_sum / $same_area_store;
                }

                if($request->tab == 'area')
                {
                    $other_ave = $same_area_ave;
                }
                else
                {
                    $other_ave = $same_size_ave;
                }


                // 差の点数
                $diff = $sales_ave - $other_ave;

                // 要注意マーク
                if($sales_ave < $other_ave * 0.5)
                {
                    $warning = true ;
                }
                else
                {
                    $warning = false;
                }
                
                // 金額
                $amount = $diff * $product->unit_price;

                //在庫数を入れる 
                $initial_stock = $product->initialStocks()->where('store_id', $store_id)->sum('quantity');
                $arrival_sum = $product->arrivals()->where('store_id', $store_id)->sum('quantity');
                $sales_sum = $product->sales()->where('store_id', $store_id)->sum('quantity');
                $out_store_quantity = $product->transfers()->where('out_store_id', $store_id)->sum('quantity');
                $in_store_quantity = $product->transfers()->where('in_store_id', $store_id)->sum('quantity');

                $product_stock = $initial_stock + $arrival_sum - $sales_sum - $out_store_quantity + $in_store_quantity;



                $row = [
                        'product' => $product,
                        'my_ave' => $sales_ave,
                        'weeks' => $sales_per_week,
                        'other_ave' => $other_ave,
                        'diff' => $diff,
                        'warning' => $warning,
                        'amount' => $amount,
                        'stocks' => $product_stock,
                        ];
                
                $rows[] = $row;
            }
            $rows = collect($rows)->sortByDesc(function ($row) {return abs($row['diff']);});
        }


        // dd($rows);

        return view('sales.confirm')->with('rows', $rows)->with('week_labels', $week_labels)->with('tab', $request->tab);
    }

    public function create()
    {
        return view('sales.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_code' => 'required|min:7|max:7|exists:products,product_code',
            'sales_quantities' => 'required|integer|min:1',
            'sales_date' => 'required|date'
        ]);

        $product = Product::where('product_code', $request->product_code)->first();

        // もう一度登録した時のエラー修正は修正画面で行う。
        if(Sale::where('store_id', Auth::user()->store_id)->where('product_id', $product->id)->where('sale_date', $request->sales_date)->exists())
        {
            return back()->withErrors(['sales_date' => 'その日分はもう登録されています'])->withInput();
        }

        Sale::create([
            'store_id' => Auth::user()->store_id,
            'product_id' => $product->id,
            'sale_date' => $request->sales_date,
            'quantity' => $request->sales_quantities
        ]);

        return redirect()->route('sales.create');
    }
}
