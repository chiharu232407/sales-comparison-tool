@extends('layouts.app')

@section('title', 'メニュー')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <a href="{{route('products.search')}}">商品検索</a>
                    <a href="{{route('sales.confirm')}}">売上確認</a>
                    <a href="{{route('insert')}}">各種登録</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
