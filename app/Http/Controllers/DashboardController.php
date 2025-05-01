<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;

class DashboardController extends Controller
{
    public function dashboard(){
        $products = Product::count();
       return view('backend.index',compact('products'));
    }

    public function customerData(){
        return view('backend.customerData');
     }

     public function reviews(){
        return view('backend.reviews');
    }
}
