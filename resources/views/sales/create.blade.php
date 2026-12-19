@extends('layouts.app')

@section('title', 'Serch Products')
    
@section('content')
    <form action="{{route('sales.store')}}" method="post">
        @csrf

    <label for="product_code">商品CD</label>
    <input type="text" name="product_code" value="{{old('product_code')}}">

    <label for="sales_quantities">販売数量</label>
    <input type="number" name="sales_quantities" value="{{old('sales_quantities')}}">

    <label for="sales_date">販売日</label>
    <input type="date" name="sales_date" value="{{old('sales_date')}}">

    <button type="submit">登録</button>
    </form>
    @error('sales_date')
        <div class="text-danger">{{$message}}</div>        
    @enderror
@endsection