@extends('layouts.app')

@section('title', '商品検索')

@section('content')
    <h2>商品検索</h2>

    <div class="container">
        <div class="row">
            <div class="col">
                <form action="{{ route('products.search') }}" method="GET">
                    <label for="product_code">商品CD</label>
                    <input type="text" name="product_code" id="" placeholder="1234567">
                    <button type="submit">検索</button>
                </form>
                @if ($input)
                    <div class="card">
                        <div class="card-body">
                            <p>商品CD:{{ $input->product_code }}</p>
                            <p>商品名: {{ $input->name }}</p>
                            <p>金額: {{ number_format($input->unit_price) }}</p>
                            @if ($product_stock <= 0)
                                <p class="text-danger">商品数:欠品</p>
                            @else
                                <p>在庫数: {{ $product_stock }}</p>
                            @endif

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>店</th>
                                        @foreach ($week_labels as $label)
                                            <th>{{ $label }}週</th>
                                        @endforeach
                                        <th>平均週販</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- 自店の行 --}}
                                    <tr>
                                        <td>{{ Auth::user()->store->name }}（自店）</td>
                                        @foreach ($sales_per_week as $quantity)
                                            <td>{{ $quantity }}</td>
                                        @endforeach
                                        <td>{{ $sales_ave }}</td>
                                    </tr>

                                    {{-- 他店の行（9行） --}}
                                    @foreach ($selected_sales_per_week as $store_name => $one_store)
                                        <tr>
                                            <td>{{ $store_name }}</td>
                                            @foreach ($one_store as $quantity)
                                                <td>{{ $quantity }}</td>
                                            @endforeach
                                            <td>{{ $selected_store_ave[$store_name] }}</td>
                                        </tr>
                                    @endforeach

                                    {{-- 同規模店の行 --}}
                                    <tr>
                                        <td>同規模店の平均</td>
                                        <td colspan="4"></td>
                                        <td>{{ $same_size_ave }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @elseif($request->product_code)
                    <div>この商品はありません</div>
                @else
                @endif
                <h4 class="mt-5">商品一覧</h4>
                <table class="table">
                    <thead>
                        <tr>
                            <th>商品CD</th>
                            <th>商品名</th>
                            <th>単価</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($all_products as $product)
                            <tr>
                                <td><a
                                        href="{{ route('products.search', ['product_code' => $product->product_code]) }}">{{ $product->product_code }}</a>
                                </td>
                                <td>{{ $product->name }}</td>
                                <td>{{ number_format($product->unit_price) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


@endsection
