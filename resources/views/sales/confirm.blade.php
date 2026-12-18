@extends('layouts.app')

@section('title', 'Serch Products')
    
@section('content')
    <h2>売上確認</h2>

    <table class="table">
        <thead>
            <tr>
                <th>商品CD</th>
                <th>商品名</th>
                <th>単価</th>
                <th>自店の平均</th>
                @foreach ($week_labels as $label)
                <th>推移（{{$label}}</th>
                @endforeach
                <th>同規模店の平均</th>
            </tr>
        </thead>

            
       
        <tbody> 
            @foreach ($rows as $row)
            <tr>
                <td>{{$row['product']->product_code}}</td>
                <td>{{$row['product']->name}}</td>
                <td>{{$row['product']->unit_price}}</td>
                <td>{{$row['my_ave']}}</td>
                @foreach ($row['weeks'] as $quantity)
                <td>{{$quantity}}</td>    
                @endforeach
                <td>{{$row['other_ave']}}</td>
            </tr>
            @endforeach    
            
        </tbody>
    </table>
@endsection