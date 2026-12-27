@extends('layouts.app')

@section('title', 'المنتجات')

@section('content')
<h1 class="text-center mb-4">منتجاتنا</h1>

<div class="row">
@forelse($products as $product)
    <div class="col-md-4 mb-3">
        <div class="card h-100 {{ $loop->first ? 'border-primary' : '' }} {{ $loop->last ? 'border-danger' : '' }}">
            <img src="{{ $product['image'] }}" class="card-img-top">
            <div class="card-body text-center">
                <h5>{{ $loop->iteration }}. {{ $product['name'] }}</h5>
                <p>{{ $product['category'] }}</p>
                <p>{{ $product['price'] }} شيكل</p>

                @if($product['price'] < 50)
                    <span class="badge bg-success">عرض خاص</span>
                @endif

                <br><br>
                <a href="{{ route('products.show', $product['id']) }}" class="btn btn-primary">التفاصيل</a>
            </div>
        </div>
    </div>
@empty
    <p class="text-center">لا توجد منتجات حاليا</p>
@endforelse
</div>
@endsection