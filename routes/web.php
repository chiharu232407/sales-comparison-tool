<?php

use App\Http\Controllers\InsertController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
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
    }
    );

    // INSERT
    Route::get('/insert', [InsertController::class, 'insert'])->name('insert');


}

);
