<?php

namespace App\Http\Controllers;
use App\Models\Arrival;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Support\Facades\Auth;


use Illuminate\Http\Request;

class ArrivalController extends Controller
{
    private $arrival;

    public function __construct(Arrival $arrival)
    {
        $this->arrival = $arrival;
    }
    
    public function create()
    {        
        $store_id = Auth::user()->store_id; 
        $all_stores = Store::where('id' , '!=', $store_id)->get();

        return view('arrivals.create')->with('all_stores', $all_stores);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_code' => 'required|min:7|max:7|exists:products,product_code',
            'quantity' => 'required|integer|min:1',
            'arrival_date' => 'required|date'
        ]);

        $product = Product::where('product_code', $request->product_code)->first();

        // もう一度登録した時のエラー修正は修正画面で行う。
        if(Arrival::where('store_id', Auth::user()->store_id)->where('product_id', $product->id)->where('arrival_date', $request->arrival_date)->exists())
        {
            return back()->withErrors(['arrival_date' => 'その入荷はもう登録されています'])->withInput();
        }

        Arrival::create([
            'store_id' => Auth::user()->store_id,
            'product_id' => $product->id,
            'arrival_date' => $request->arrival_date,
            'quantity' => $request->quantity
        ]);

        return redirect()->route('arrivals.create');
    }
}
