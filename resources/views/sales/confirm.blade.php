@extends('layouts.app')

@section('title', 'Serch Products')
    
@section('content')
    <h2>売上確認</h2>

    <table class="table">
        <thead>
            <tr>
                <th>差の点数</th>
                <th>要注意</th>
                <th>商品CD</th>
                <th>商品名</th>
                <th>単価</th>
                <th>自店の平均</th>
                @foreach ($week_labels as $label)
                <th>推移（{{$label}}</th>
                @endforeach
                <th>同規模店の平均</th>
                <th>金額</th>
                <th>在庫数</th>
            </tr>
        </thead>

            
       
        <tbody> 
            @foreach ($rows as $row)
            <tr>
                <td>{{number_format($row['diff'],1)}}</td>
                <td>
                    @if ($row['warning'] == true)
                        <i class="fa-solid fa-triangle-exclamation text-danger"></i>
                    @endif
                </td>
                <td>{{$row['product']->product_code}}</td>
                <td>{{$row['product']->name}}</td>
                <td>{{$row['product']->unit_price}}</td>
                <td>{{number_format($row['my_ave'],1)}}</td>
                @foreach ($row['weeks'] as $quantity)
                <td>{{$quantity}}</td>    
                @endforeach
                <td>{{number_format($row['other_ave'],1)}}</td>
                <td>{{number_format($row['amount'])}}</td>
                <td>{{$row['stocks']}}</td>
            </tr>
            @endforeach    
            
        </tbody>
    </table>
@endsection