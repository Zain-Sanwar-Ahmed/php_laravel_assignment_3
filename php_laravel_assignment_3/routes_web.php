<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class,'index']);

Route::get('/products',[ProductController::class,'list']);
Route::get('/product/{id}',[ProductController::class,'details']);

Route::get('/products-json',[ProductController::class,'jsonResponse']);

Route::get('/go-products',[ProductController::class,'redirectResponse']);

Route::get('/product-create',[ProductController::class,'create']);
Route::post('/product-store',[ProductController::class,'store']);

Route::get('/confirmation',[ProductController::class,'confirmation']);

Route::get('/category-products',[ProductController::class,'categoryProducts']);

Route::get('/search',[ProductController::class,'search']);
Route::get('/sort-asc',[ProductController::class,'sortAsc']);
Route::get('/sort-desc',[ProductController::class,'sortDesc']);