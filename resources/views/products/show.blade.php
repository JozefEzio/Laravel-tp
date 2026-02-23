@extends('layouts.master')
@section('title', 'Product')
@section('content')
    <div class="container py-4">

        <a href="{{ route('products.index') }}" class="btn btn-secondary mb-4">
            Retour aux produits
        </a>
        @if ($product)
            <div class="row">
                <div class="col-md-5 text-center">
                    <img src="{{ asset('images/' . $product['image']) }}" class="img-fluid"
                        style="max-height: 350px; object-fit: contain;">
                </div>

                <div class="col-md-7">
                    <h2 class="mb-3">{{ $product['title'] }}</h2>

                    <h5 class="text-success mb-3">
                        Processeur : {{ $product['price'] }}
                    </h5>

                    <p class="lead">
                        {{ $product['description'] }}
                    </p>
                </div>
            </div>
        @else
            <p>Nos Produit</p>
        @endif

    </div>
@endsection
