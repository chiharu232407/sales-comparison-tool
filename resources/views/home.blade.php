@extends('layouts.app')

@section('title', 'メニュー')

@section('content')
<div class="container" style="max-width: 600px;">
    <h2 class="mb-4">メニュー</h2>

    <div class="d-grid gap-3">
        <a href="{{ route('products.search') }}" class="btn btn-outline-primary btn-lg">
            <i class="fa-solid fa-magnifying-glass me-2"></i>商品検索
        </a>
        <a href="{{ route('sales.confirm') }}" class="btn btn-outline-primary btn-lg">
            <i class="fa-solid fa-chart-column me-2"></i>売上確認
        </a>
        <a href="{{ route('insert') }}" class="btn btn-outline-primary btn-lg">
            <i class="fa-solid fa-pen-to-square me-2"></i>各種登録
        </a>
    </div>
</div>
@endsection