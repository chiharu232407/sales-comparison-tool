@extends('layouts.app')

@section('title', 'Serch Products')
    
@section('content')
    <h2>売上確認</h2>

    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a href="{{route('sales.confirm', ['tab' => 'same_size'])}}" class="nav-link @if($tab != 'area') active @endif">同規模店比較</a>
        </li>
        <li class="nav-item">
            <a href="{{route('sales.confirm', ['tab' => 'area'])}}" class="nav-link @if($tab == 'area') active @endif">エリア比較</a>
        </li>
    </ul>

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
                <th>
                    @if($tab != 'area')
                    同規模店の平均
                    @else
                    同エリアの平均
                    @endif
                </th>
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