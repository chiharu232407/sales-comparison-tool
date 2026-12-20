@extends('layouts.app')

@section('title', 'Serch Products')

@section('content')
    <form action="{{route('transfers.store')}}" method="post">
        @csrf

    <label for="product_code">商品CD</label>
    <input type="text" name="product_code" value="{{old('product_code')}}">

    <label for="quantity">移動数量</label>
    <input type="number" name="quantity" value="{{old('quantity')}}">

    <label for="transfer_date">移動登録日</label>
    <input type="date" name="transfer_date" value="{{old('transfer_date')}}">

    <label for="transfer_store">移動先店舗</label>
    <select name="transfer_store" id="transfer_store">
        <option value="" hidden>店舗を選んでください</option>
        @foreach ($all_stores as $store)
        <option value="{{$store->id}}">{{$store->name}}</option>
        @endforeach
    </select>

    <button type="submit">登録</button>
    </form>
    @error('transfer_date')
        <div class="text-danger">{{$message}}</div>        
    @enderror
    @error('transfer_store')
        <div class="text-danger">{{$message}}</div>        
    @enderror
@endsection