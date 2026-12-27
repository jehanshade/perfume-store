@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <div class="text-center py-5">
        <h1>أهلاً بك في متجر عطور </h1>
        <p class="lead">أجمل العطور العربية والفرنسية بأسعار مناسبة</p>
       <a href="{{ route('products.index') }}" class="btn btn-dark btn-lg">تصفح المنتجات</a>
    </div>
@endsection