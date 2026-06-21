@extends('layouts.master')

@section('content')

<h2>Products</h2>

@foreach($products as $product)

<p>

<a href="/product/{{ $product->id }}">

{{ $product->name }}

</a>

</p>

@endforeach

@endsection