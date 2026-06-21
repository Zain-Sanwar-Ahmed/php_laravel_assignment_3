@extends('layouts.master')

@section('content')

@if(session('success'))

<h3>{{ session('success') }}</h3>

@endif

@php

$product = session('product');

@endphp

<p>Name: {{ $product['name'] }}</p>

<p>Price: {{ $product['price'] }}</p>

<p>Stock: {{ $product['stock'] }}</p>

@endsection