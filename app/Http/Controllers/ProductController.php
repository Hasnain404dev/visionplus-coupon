<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function products(){
        return view('backend.products.index');
    }

    public function createProduct(){
        return view('backend.products.create');
    }

    public function editProduct(){
        return view('backend.products.edit');
    }
}
