@extends('layouts.master')

@section('content')

<form action="/product-store" method="POST">

@csrf

<input type="text" name="name" placeholder="Name">

<br><br>

<input type="number" name="price" placeholder="Price">

<br><br>

<input type="number" name="stock" placeholder="Stock">

<br><br>

<button type="submit">

Save Product

</button>

</form>

@endsection