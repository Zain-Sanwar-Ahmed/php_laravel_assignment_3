@extends('layouts.master')

@section('content')

@foreach($categories as $category)

<h3>{{ $category->name }}</h3>

<ul>

@foreach($category->products as $product)

<li>{{ $product->name }}</li>

@endforeach

</ul>

@endforeach

@endsection