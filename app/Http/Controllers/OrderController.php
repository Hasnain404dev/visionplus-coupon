<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Prescription;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function orders(Request $request)
    {
        // Start with a base query
        $query = Order::with('items.product')->latest();

        // Apply filters if provided
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by status if provided
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Determine items per page
        $perPage = 20;
        if ($request->has('show') && in_array($request->show, [20, 30, 40])) {
            $perPage = (int)$request->show;
        }

        // Get paginated results
        $orders = $query->paginate($perPage)->withQueryString();

        return view('backend.orders.index', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Order::with(['items.product'])->findOrFail($id);

        // Load prescriptions for each order item
        foreach ($order->items as $item) {
            $prescription = Prescription::where('product_id', $item->product_id)
                ->where(function($query) use ($order) {
                    $query->where('user_id', $order->user_id)
                          ->orWhere('session_id', $order->session_id);
                })
                ->first();

            $item->prescription = $prescription;
        }

        return view('backend.orders.orderDetail', compact('order'));
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        return view('backend.orders.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        // Validate the request
        $validatedData = $request->validate([
            'status' => 'sometimes|required|in:pending,processing,completed,cancelled',
            'admin_notes' => 'sometimes|nullable|string',
        ]);

        // Update the order with validated data
        $order->fill($validatedData);
        $order->save();

        return redirect()->back()->with('success', 'Order updated successfully');
    }

    public function delete($id)
    {
        $order = Order::findOrFail($id);

        // Delete related order items
        $order->items()->delete();

        // Delete the order
        $order->delete();

        return redirect()->route('admin.orders')->with('success', 'Order deleted successfully');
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










