@extends('layouts.app')

@section('title', '404')

@section('content')
<div class="text-center">
    <h1>404</h1>
    <p>الصفحة غير موجودة</p>
    <a href="{{ route('home') }}" class="btn btn-primary">العودة للرئيسية</a>
</div>
@endsection
