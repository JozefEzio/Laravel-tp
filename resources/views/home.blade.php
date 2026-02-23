@extends('layouts.master')
@section('title', 'Home Page')
@section('content')
    <h1>Bienvenue a la Accueil</h1>
    <a href="{{ route('products.index') }}" class="btn btn-primary p-2 rounded">Products page</a>
@endsection