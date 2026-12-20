@extends('layouts.app')

@section('title', '販売の登録')

@section('content')
<div class="container" style="max-width: 600px;">
    <h2 class="mb-4">販売の登録</h2>

    <form action="{{ route('sales.store') }}" method="post">
        @csrf

        <div class="mb-3">
            <label for="product_code" class="form-label">商品CD</label>
            <input type="text" name="product_code" id="product_code" class="form-control" value="{{ old('product_code') }}" placeholder="1234567">
            @error('product_code')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="sales_quantities" class="form-label">販売数量</label>
            <input type="number" name="sales_quantities" id="sales_quantities" class="form-control" value="{{ old('sales_quantities') }}">
            @error('sales_quantities')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="sales_date" class="form-label">販売日</label>
            <input type="date" name="sales_date" id="sales_date" class="form-control" value="{{ old('sales_date') }}">
            @error('sales_date')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">登録</button>
        <a href="{{ route('insert') }}" class="btn btn-outline-secondary">戻る</a>
    </form>
</div>
@endsection