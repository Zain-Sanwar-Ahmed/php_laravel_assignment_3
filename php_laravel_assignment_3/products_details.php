@extends('layouts.master')

@section('content')

<h2>Product Details</h2>

<p>Name: {{ $product->name }}</p>

<p>Price: {{ $product->price }}</p>

<p>Stock: {{ $product->stock }}</p>

@endsection