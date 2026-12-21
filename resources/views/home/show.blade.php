@extends('layouts.front')
@section('content')
<div class="container marketing my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4">
                <h2 class="fw-normal mb-3">{{ $product->name }}</h2>
                <p class="text-muted mb-2">
                    <strong>الصنف:</strong> {{ $category->name ?? $product->category_id }}
                </p>
                <p class="mb-2">
                    <strong>السعر:</strong> {{ $product->price }}
                </p>
                <p class="mb-2">
                    <strong>الكمية المتوفرة:</strong> {{ $product->quantity }}
                </p>
                <p class="mb-4">
                    <strong>المواصفات:</strong> {{ $product->description }}
                </p>
                <a href="{{ url('/') }}" class="btn btn-secondary">رجوع للصفحة الرئيسية</a>
            </div>
        </div>
    </div>
</div>
@endsection
