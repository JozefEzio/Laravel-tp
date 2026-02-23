@extends('layouts.master')
@section('title', 'Products')
@section('content')
    <div class="container py-4">
        @if ($products)
            <div class="d-flex gap-2 justify-content-center">
                @foreach ($products as $product)
                    <x-product-card :product="$product"  />
                @endforeach
            </div>
        @else
            <p>Nos Produits</p>
        @endif
    </div>
@endsection
