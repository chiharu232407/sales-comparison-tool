<?php

use App\Http\Controllers\InsertController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ArrivalController;
use App\Http\Controllers\TransferController;
use App\Models\Transfer;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('home');
});

Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['middleware' => 'auth'], function()
{
    // PRODUCT
    Route::group(['prefix' => 'products' , 'as' => 'products.'], function()
    {
        Route::get('/search', [ProductController::class, 'search'])->name('search');
        
    });

    // SALE
    Route::group(['prefix' =>'sales', 'as' => 'sales.'], function()
    {
        Route::get('confirm', [SaleController::class, 'confirm'])->name('confirm');
        Route::get('/create', [SaleController::class, 'create'])->name('create');
        Route::post('store', [SaleController::class, 'store'])->name('store');
    }
    );

    // INSERT
    Route::get('/insert', [InsertController::class, 'insert'])->name('insert');

    // ARRIVAL
    Route::group(['prefix' => 'arrivals', 'as' => 'arrivals.'], function()
    {
        Route::get('create', [ArrivalController::class, 'create'])->name('create');
        Route::post('store', [ArrivalController::class, 'store'])->name('store');
    }
    );
    // TRANSFER
    Route::group(['prefix' => 'transfers', 'as' => 'transfers.'], function()
    {
        Route::get('create', [TransferController::class, 'create'])->name('create');
        Route::post('store', [TransferController::class, 'store'])->name('store');
    }
    );

}

);
