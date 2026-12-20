<?php

namespace App\Http\Controllers;

use App\Models\Transfer;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Support\Facades\Auth;

class TransferController extends Controller
{
    public function create()
    {        
        $store_id = Auth::user()->store_id; 
        $all_stores = Store::where('id' , '!=', $store_id)->get();

        return view('transfers.create')->with('all_stores', $all_stores);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_code' => 'required|min:7|max:7|exists:products,product_code',
            'quantity' => 'required|integer|min:1',
            'transfer_date' => 'required|date',
            'transfer_store' => 'required'
        ]);

        $product = Product::where('product_code', $request->product_code)->first();
        if($request->quantity > $product->stock(Auth::user()->store_id))
        {
            return back()->withErrors(['quantity' => '在庫が足りません'])->withInput();
        }

        // もう一度登録した時のエラー修正は修正画面で行う。
        if(Transfer::where('out_store_id', Auth::user()->store_id)->where('product_id', $product->id)->where('transfer_date', $request->transfer_date)->where('in_store_id', $request->transfer_store)->exists())
        {
            return back()->withErrors(['transfer_date' => 'その移動はもう登録されています'])->withInput();
        }

        if(Auth::user()->store_id == $request->transfer_store)
        {
            return back()->withErrors(['transfer_store' => '出庫先店舗と入荷先店舗が一致しています。'])->withInput();
        }

        Transfer::create([
            'out_store_id' => Auth::user()->store_id,
            'in_store_id' => $request->transfer_store,
            'product_id' => $product->id,
            'transfer_date' => $request->transfer_date,
            'quantity' => $request->quantity
        ]);

        return redirect()->route('transfers.create');
    }
}
