@extends('layouts.app')

@section('title', 'Serch Products')

@section('content')
    <h2>商品検索</h2>

    <div class="container">
        <div class="row">
            <div class="col">
                <form action="{{ route('products.search') }}" method="GET">
                    <label for="product_code">商品CD</label>
                    <input type="text" name="product_code" id="" placeholder="12345678">
                    <button type="submit">検索</button>
                </form>
                @if ($input)
                        <div class="card">
                            <div class="card-body">
                                <p>商品CD: {{ $input->product_code }}</p>
                                <p>商品名: {{ $input->name }}</p>
                                <p>金額: {{ $input->unit_price }}</p>
                                <p>在庫数: {{$product_stock}}</p>
                                <p>直近4週の自店の平均週販: {{$sales_ave}} (@foreach ($sales_per_week as $quantity) {{$quantity}}@endforeach)</p>

                                @foreach($selected_sales_per_week as $store_name =>$one_store )
                                <p>
                                    直近4週の{{$store_name}}の平均週販:
                                    {{$selected_store_ave[$store_name]}}          
                                (@foreach( $one_store as $quantity)
                                        {{$quantity}}
                                    @endforeach)
                                </p>
                                @endforeach
                                <p>同規模店の平均週販: {{$same_size_ave}}</p>
                                
                            </div>
                        </div>
                @elseif($request->product_code)
                        <div>この商品はありません</div>
                @else
                @endif
            </div>
        </div>
    </div>


@endsection
