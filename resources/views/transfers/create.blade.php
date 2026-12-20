@extends('layouts.app')

@section('title', '移動の登録')

@section('content')
<div class="container" style="max-width: 600px;">
    <h2 class="mb-4">移動の登録</h2>

    <form action="{{ route('transfers.store') }}" method="post">
        @csrf

        <div class="mb-3">
            <label for="product_code" class="form-label">商品CD</label>
            <input type="text" name="product_code" id="product_code" class="form-control" value="{{ old('product_code') }}" placeholder="1234567">
            @error('product_code')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label">移動数量</label>
            <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity') }}">
            @error('quantity')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="transfer_date" class="form-label">移動日</label>
            <input type="date" name="transfer_date" id="transfer_date" class="form-control" value="{{ old('transfer_date') }}">
            @error('transfer_date')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="transfer_store" class="form-label">移動先店舗</label>
            <select name="transfer_store" id="transfer_store" class="form-select">
                <option value="" hidden>店舗を選んでください</option>
                @foreach ($all_stores as $store)
                    <option value="{{ $store->id }}" @if (old('transfer_store') == $store->id) selected @endif>{{ $store->name }}</option>
                @endforeach
            </select>
            @error('transfer_store')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">登録</button>
        <a href="{{ route('insert') }}" class="btn btn-outline-secondary">戻る</a>
    </form>
</div>
@endsection