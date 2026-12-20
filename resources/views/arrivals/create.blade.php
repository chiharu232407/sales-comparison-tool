@extends('layouts.app')

@section('title', '入荷の登録')

@section('content')
<div class="container" style="max-width: 600px;">
    <h2 class="mb-4">入荷の登録</h2>

    <form action="{{ route('arrivals.store') }}" method="post">
        @csrf

        <div class="mb-3">
            <label for="product_code" class="form-label">商品CD</label>
            <input type="text" name="product_code" id="product_code" class="form-control" value="{{ old('product_code') }}" placeholder="1234567">
            @error('product_code')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label">入荷数量</label>
            <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity') }}">
            @error('quantity')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="arrival_date" class="form-label">入荷日</label>
            <input type="date" name="arrival_date" id="arrival_date" class="form-control" value="{{ old('arrival_date') }}">
            @error('arrival_date')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">登録</button>
        <a href="{{ route('insert') }}" class="btn btn-outline-secondary">戻る</a>
    </form>
</div>
@endsection