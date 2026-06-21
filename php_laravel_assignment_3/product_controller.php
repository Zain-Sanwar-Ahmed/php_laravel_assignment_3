<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function list()
    {
        $products = Product::all();

        return view('products.list', compact('products'));
    }

    public function details($id)
    {
        $product = Product::findOrFail($id);

        return view('products.details', compact('product'));
    }

    public function jsonResponse()
    {
        return response()->json(Product::all());
    }

    public function redirectResponse()
    {
        return redirect('/products');
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        session()->flash('success','Product Created Successfully');

        Log::info('Product Submitted',$request->all());

        return redirect('/confirmation')
            ->with('product',$request->all());
    }

    public function confirmation()
    {
        return view('products.confirmation');
    }

    public function search(Request $request)
    {
        $products = DB::table('products')
            ->where('name','LIKE','%'.$request->name.'%')
            ->get();

        return view('products.list',compact('products'));
    }

    public function sortAsc()
    {
        $products = DB::table('products')
            ->orderBy('price','asc')
            ->get();

        return view('products.list',compact('products'));
    }

    public function sortDesc()
    {
        $products = DB::table('products')
            ->orderBy('price','desc')
            ->get();

        return view('products.list',compact('products'));
    }

    public function categoryProducts()
    {
        $categories = Category::with('products')->get();

        return view('category-products',compact('categories'));
    }
}