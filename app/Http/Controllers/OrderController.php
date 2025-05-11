<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Customer;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function orders(){
        return view('backend.orders.index');
    }

    public function orderDetail(){
        return view('backend.orders.orderDetail');
    }

    public function placeOrder(Request $request)
    {
        // Validate the request
        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'country' => 'required|string|max:255',
            'billing_address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zipcode' => 'required|string|max:20',
            'payment_option' => 'required|string',
            // Add conditional validation for shipping fields
            'order_notes'=> 'nullable|string',
            'shipping_country' => 'required_if:differentaddress,on',
            'shipping_address' => 'required_if:differentaddress,on',
            'shipping_city' => 'required_if:differentaddress,on',
            'shipping_state' => 'required_if:differentaddress,on',
            'shipping_zipcode' => 'required_if:differentaddress,on',
        ]);

        // Get cart items
        $userId = Auth::id();
        $sessionId = session()->getId();

        $cartItems = Cart::where(function($query) use ($userId, $sessionId) {
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId);
            }
        })->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty');
        }

        // Calculate total amount
        $totalAmount = $cartItems->sum('total_price');

        DB::beginTransaction();
        try {
            // Create or update customer data
            $customerData = [
                'first_name' => $request->fname,
                'last_name' => $request->lname,
                'email' => $request->email,
                'phone' => $request->phone,
                'company_name' => $request->cname,
                'country' => $request->country,
                'address' => $request->billing_address,
                'address2' => $request->billing_address2,
                'city' => $request->city,
                'state' => $request->state,
                'zipcode' => $request->zipcode,
            ];

            if ($userId) {
                // If user is logged in, update or create their customer record
                Customer::updateOrCreate(
                    ['user_id' => $userId],
                    $customerData
                );
            } else {
                // For guest users, check if customer exists with this email
                Customer::updateOrCreate(
                    ['email' => $request->email],
                    $customerData
                );
            }

            // Create order
            $order = new Order();
            $order->user_id = $userId;
            $order->session_id = $userId ? null : $sessionId;
            $order->order_number = 'ORD-' . strtoupper(Str::random(10));
            $order->total_amount = $totalAmount;
            $order->payment_method = $request->payment_option;

            // Billing details
            $order->first_name = $request->fname;
            $order->last_name = $request->lname;
            $order->email = $request->email;
            $order->phone = $request->phone;
            $order->company_name = $request->cname;
            $order->country = $request->country;
            $order->address = $request->billing_address;
            $order->address2 = $request->billing_address2;
            $order->city = $request->city;
            $order->state = $request->state;
            $order->zipcode = $request->zipcode;
            $order->order_notes = $request->order_notes;

            // Shipping details if different
            if ($request->has('differentaddress')) {
                $order->different_shipping = true;
                $order->shipping_first_name = $request->shipping_fname;
                $order->shipping_last_name = $request->shipping_lname;
                $order->shipping_company_name = $request->shipping_cname;
                $order->shipping_country = $request->shipping_country;
                $order->shipping_address = $request->shipping_address;
                $order->shipping_address2 = $request->shipping_address2;
                $order->shipping_city = $request->shipping_city;
                $order->shipping_state = $request->shipping_state;
                $order->shipping_zipcode = $request->shipping_zipcode;
            }

            $order->save();

            // Create order items
            foreach ($cartItems as $item) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $item->product_id;
                $orderItem->quantity = $item->quantity;
                $orderItem->price = $item->product->price;
                $orderItem->total = $item->total_price;
                $orderItem->save();
            }

            // Clear cart
            Cart::where(function($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })->delete();

            DB::commit();

            return redirect()->route('frontend.orderComplete')->with('success', 'Order placed successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error placing order: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}





