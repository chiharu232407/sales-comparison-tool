@extends('layouts.app')

@section('title', 'Serch Products')

@section('content')
    <form action="{{route('arrivals.store')}}" method="post">
        @csrf

    <label for="product_code">商品CD</label>
    <input type="text" name="product_code" value="{{old('product_code')}}">

    <label for="quantity">入荷数量</label>
    <input type="number" name="quantity" value="{{old('quantity')}}">

    <label for="arrival_date">入荷日</label>
    <input type="date" name="arrival_date" value="{{old('arrival_date')}}">

    <button type="submit">登録</button>
    </form>
    @error('arrival_date')
        <div class="text-danger">{{$message}}</div>        
    @enderror
@endsection