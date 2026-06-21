@extends('layouts.master')

@section('content')

<h2>Dashboard</h2>

<p>Total Categories: {{ $totalCategories }}</p>

<p>Total Products: {{ $totalProducts }}</p>

<p>Total Stock: {{ $totalStock }}</p>

<h3>Latest Products</h3>

<ul>

@foreach($latestProducts as $product)

<li>{{ $product->name }}</li>

@endforeach

</ul>

@endsection