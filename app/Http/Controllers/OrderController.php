<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function orders(){
        return view('backend.orders.index');
    }

    public function orderDetail(){
        return view('backend.orders.orderDetail');
    }

  
}
