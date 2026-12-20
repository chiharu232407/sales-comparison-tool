@extends('layouts.app')

@section('title', 'Serch Products')
    
@section('content')
    <h2>各種登録</h2>
    <a href="{{route('sales.create')}}">販売登録</a>
    <a href="{{route('arrivals.create')}}">入荷登録</a>
    <a href="{{route('transfers.create')}}">移動登録</a>

@endsection