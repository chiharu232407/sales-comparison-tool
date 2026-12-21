@extends('layouts.app')

@section('title', '各種登録')

@section('content')
<div class="container" style="max-width: 600px;">
    <h2 class="mb-4">各種登録</h2>

    <div class="d-grid gap-3">
        <a href="{{ route('sales.create') }}" class="btn btn-outline-primary btn-lg">販売の登録</a>
        <a href="{{ route('arrivals.create') }}" class="btn btn-outline-primary btn-lg">入荷の登録</a>
        <a href="{{ route('transfers.create') }}" class="btn btn-outline-primary btn-lg">移動の登録</a>
    </div>

    <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-4">メニューに戻る</a>
</div>
@endsection