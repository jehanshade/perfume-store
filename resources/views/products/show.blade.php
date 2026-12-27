@extends('layouts.app')

@section('title', $product['name'])

@section('content')
<div class="card mx-auto" style="max-width: 500px;">
    <img src="{{ $product['image'] }}" class="card-img-top">
    <div class="card-body text-center">
        <h2>{{ $product['name'] }}</h2>
        <p>التصنيف: {{ $product['category'] }}</p>
        <p>{{ $product['description'] }}</p>
        <h4>{{ $product['price'] }} شيكل</h4>
       <a href="{{ route('products.index') }}" class="btn btn-secondary">العودة للمنتجات</a>
    </div>
</div>
@endsection
