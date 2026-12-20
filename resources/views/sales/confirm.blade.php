@extends('layouts.app')

@section('title', '売上確認')

@section('content')
    <h2>売上確認</h2>

    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a href="{{ route('sales.confirm', ['tab' => 'yesterday']) }}"
                class="nav-link @if ($tab == 'yesterday') active @endif">昨日</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('sales.confirm', ['tab' => 'week']) }}"
                class="nav-link @if ($tab == 'week') active @endif">先週</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('sales.confirm', ['tab' => 'month']) }}"
                class="nav-link @if ($tab == 'month') active @endif">今月</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('sales.confirm', ['tab' => 'same_size']) }}"
                class="nav-link @if ($tab == 'same_size' || $tab == null) active @endif">同規模店比較</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('sales.confirm', ['tab' => 'area']) }}"
                class="nav-link @if ($tab == 'area') active @endif">エリア比較</a>
        </li>
    </ul>

    <table class="table">
        @if ($tab == 'yesterday' || $tab == 'week' || $tab == 'month')
            <thead>
                <tr>
                    <th>商品CD</th>
                    <th>商品名</th>
                    <th>単価</th>
                    <th>販売数量</th>
                    <th>売上金額</th>
                    <th>在庫数</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                    <tr>
                        <td>{{ $row['product']->product_code }}</td>
                        <td>{{ $row['product']->name }}</td>
                        <td>{{ number_format($row['product']->unit_price)}}</td>
                        <td>{{ $row['sales_quantities'] }}</td>
                        <td>{{ number_format($row['sales']) }}</td>
                        @if ($row['stocks'] <= 0)
                            <td class="text-danger">欠品</td>
                        @else
                            <td>({{ $row['stocks'] }})</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        @else
            <thead>
                <tr>
                    <th>差の点数</th>
                    <th>要注意</th>
                    <th>商品CD</th>
                    <th>商品名</th>
                    <th>単価</th>
                    <th>自店の平均</th>
                    @foreach ($week_labels as $label)
                        <th>{{ $label }}週</th>
                    @endforeach
                    <th>
                        @if ($tab != 'area')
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
                        <td>{{ number_format($row['diff'], 1) }}</td>
                        <td>
                            @if ($row['warning'] == true)
                                <i class="fa-solid fa-triangle-exclamation text-danger"></i>
                            @endif
                        </td>
                        <td>{{ $row['product']->product_code }}</td>
                        <td>{{ $row['product']->name }}</td>
                        <td>{{ number_format($row['product']->unit_price)}}</td>
                        <td>{{ number_format($row['my_ave'], 1) }}</td>
                        @foreach ($row['weeks'] as $quantity)
                            <td>{{ $quantity }}</td>
                        @endforeach
                        <td>{{ number_format($row['other_ave'], 1) }}</td>
                        <td>{{ number_format($row['amount']) }}</td>
                        @if ($row['stocks'] <= 0)
                            <td class="text-danger">欠品</td>
                        @else
                            <td>在庫数: {{ $row['stocks'] }}</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        @endif
    </table>
@endsection
