<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view ('home');
    }
    public function productList()
    {
        return view('product.index');
    }
    public function create()
    {
        return view('product.addProduct');
    }
    public function updateproduct()
    {
        return view ('product.updateProduct');
    }
}
