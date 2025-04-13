<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard(){
       return view('backend.index');
    }

    public function customerData(){
        return view('backend.customerData');
     }

     public function reviews(){
        return view('backend.reviews');
    }
}
