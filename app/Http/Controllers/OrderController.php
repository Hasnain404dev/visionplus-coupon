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
use App\Mail\AdminOrderNotification;
use App\Mail\CustomerOrderConfirmation;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function orders(Request $request)
    {
        // Start with a base query
        $query = Order::with('items.product')->latest();

        // Apply filters if provided
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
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
                ->where(function ($query) use ($order) {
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
        return view('backend.order.edit', compact('order'));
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

    // public function placeOrder(Request $request)
    // {
    //     // Validate the request
    //     $request->validate([
    //         'fname' => 'required',
    //         'lname' => 'required',
    //         'billing_address' => 'required',
    //         'city' => 'required',
    //         'state' => 'required',
    //         'zipcode' => 'required',
    //         'phone' => 'required',
    //         'email' => 'required|email',
    //         'payment_option' => 'required',
    //     ]);

    //     // Get cart items
    //     $userId = Auth::id();
    //     $sessionId = session()->getId();

    //     $cartItems = Cart::where(function ($query) use ($userId, $sessionId) {
    //         if ($userId) {
    //             $query->where('user_id', $userId);
    //         } else {
    //             $query->where('session_id', $sessionId);
    //         }
    //     })->with('product')->get();

    //     // Get prescription if exists
    //     $prescriptionId = session('prescription_id');
    //     $prescription = null;

    //     if ($prescriptionId) {
    //         $prescription = \App\Models\Prescription::find($prescriptionId);
    //     }

    //     // If cart is empty and no prescription, redirect back
    //     if ($cartItems->isEmpty() && !$prescription) {
    //         return redirect()->back()->with('error', 'Your cart is empty');
    //     }

    //     // Calculate total amount
    //     $totalAmount = $cartItems->sum('total_price');

    //     // Add prescription price if exists
    //     if ($prescription) {
    //         $totalAmount += $prescription->total_price;
    //     }

    //     // Generate unique order number
    //     $orderNumber = 'ORD-' . strtoupper(uniqid());

    //     // Create order
    //     $order = Order::create([
    //         'user_id' => $userId,
    //         'order_number' => $orderNumber,
    //         'session_id' => $userId ? null : $sessionId,
    //         'total_amount' => $totalAmount,
    //         'status' => 'pending',
    //         'payment_method' => $request->payment_option,
    //         'first_name' => $request->fname,
    //         'last_name' => $request->lname,
    //         'email' => $request->email,
    //         'phone' => $request->phone,
    //         'company_name' => $request->cname,
    //         'country' => $request->country ?? 'Pakistan',
    //         'address' => $request->billing_address,
    //         'address2' => $request->billing_address2,
    //         'city' => $request->city,
    //         'state' => $request->state,
    //         'zipcode' => $request->zipcode,
    //         'order_notes' => $request->order_notes,
    //     ]);

    //     // Create or update customer record
    //     $customerData = [
    //         'user_id' => $userId,
    //         'first_name' => $request->fname,
    //         'last_name' => $request->lname,
    //         'email' => $request->email,
    //         'phone' => $request->phone,
    //         'company_name' => $request->cname,
    //         'country' => $request->country ?? 'Pakistan',
    //         'address' => $request->billing_address,
    //         'address2' => $request->billing_address2,
    //         'city' => $request->city,
    //         'state' => $request->state,
    //         'zipcode' => $request->zipcode,
    //     ];

    //     // If user is logged in, update or create their customer record
    //     if ($userId) {
    //         Customer::updateOrCreate(
    //             ['user_id' => $userId],
    //             $customerData
    //         );
    //     } else {
    //         // For guest users, create a new customer record
    //         Customer::create($customerData);
    //     }

    //     // Handle shipping data if different shipping is selected
    //     if ($request->has('different_shipping') && $request->different_shipping) {
    //         $order->update([
    //             'different_shipping' => true,
    //             'shipping_country' => $request->shipping_country,
    //             'shipping_address' => $request->shipping_address,
    //             'shipping_address2' => $request->shipping_address2,
    //             'shipping_city' => $request->shipping_city,
    //             'shipping_state' => $request->shipping_state,
    //             'shipping_zipcode' => $request->shipping_zipcode,
    //         ]);
    //     }

    //     // Create order items from cart
    //     foreach ($cartItems as $item) {
    //         // Ensure price is not null by using the product's price if cart item price is null
    //         $price = $item->price ?? ($item->product->discountprice ?: $item->product->price);

    //         OrderItem::create([
    //             'order_id' => $order->id,
    //             'product_id' => $item->product_id,
    //             'quantity' => $item->quantity,
    //             'price' => $price,
    //             'total' => $item->total_price,
    //         ]);
    //     }

    //     // Add prescription to order if exists
    //     if ($prescription) {
    //         // Create order item for prescription
    //         OrderItem::create([
    //             'order_id' => $order->id,
    //             'product_id' => $prescription->product_id,
    //             'quantity' => 1,
    //             'price' => $prescription->total_price,
    //             'total' => $prescription->total_price,
    //             'prescription_id' => $prescription->id,
    //         ]);

    //         // Update prescription status to 'processing' since it's now part of an order
    //         $prescription->update(['status' => 'processing']);
    //     }
    //     // Clear cart
    //     Cart::where(function ($query) use ($userId, $sessionId) {
    //         if ($userId) {
    //             $query->where('user_id', $userId);
    //         } else {
    //             $query->where('session_id', $sessionId);
    //         }
    //     })->delete();

    //     // Clear prescription from session
    //     session()->forget('prescription_id');

    //     // Redirect to thank you page
    //     return redirect()->route('frontend.orderComplete');
    // }


    public function placeOrder(Request $request)
    {
        // Validate the request with proper error messages
        $validated = $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'billing_address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zipcode' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'payment_option' => 'required', // Add your payment methods
        ], [
            'fname.required' => 'First name is required',
            'email.email' => 'Please enter a valid email address',
            // Add more custom messages as needed
        ]);

        // Begin database transaction for data consistency
        return DB::transaction(function () use ($request, $validated) {
            // Get cart items with product relationship
            $userId = Auth::id();
            $sessionId = session()->getId();

            $cartItems = Cart::with('product')
                ->where(function ($query) use ($userId, $sessionId) {
                    $userId ? $query->where('user_id', $userId)
                        : $query->where('session_id', $sessionId);
                })
                ->get();

            // Get prescription if exists
            $prescription = $request->session()->has('prescription_id')
                ? Prescription::find($request->session()->get('prescription_id'))
                : null;

            // Validate cart and prescription
            if ($cartItems->isEmpty() && !$prescription) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty'
                ]);
            }

            // Calculate total amount
            $totalAmount = $cartItems->sum('total_price') + optional($prescription)->total_price;

            // Create order with all data
            $order = Order::create([
                'user_id' => $userId,
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'session_id' => $userId ? null : $sessionId,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'payment_method' => $request->payment_option,
                'first_name' => $validated['fname'],
                'last_name' => $validated['lname'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'company_name' => $request->cname,
                'country' => $request->country ?? 'Pakistan',
                'address' => $validated['billing_address'],
                'address2' => $request->billing_address2,
                'city' => $validated['city'],
                'state' => $validated['state'],
                'zipcode' => $validated['zipcode'],
                'order_notes' => $request->order_notes,
            ]);

            // Handle customer record
            Customer::updateOrCreate(
                ['email' => $validated['email']],
                [
                    'user_id' => $userId,
                    'first_name' => $validated['fname'],
                    'last_name' => $validated['lname'],
                    'phone' => $validated['phone'],
                    'company_name' => $request->cname,
                    'country' => $request->country ?? 'Pakistan',
                    'address' => $validated['billing_address'],
                    'address2' => $request->billing_address2,
                    'city' => $validated['city'],
                    'state' => $validated['state'],
                    'zipcode' => $validated['zipcode'],
                ]
            );

            // Handle shipping if different
            if ($request->boolean('different_shipping')) {
                $order->update([
                    'different_shipping' => true,
                    'shipping_country' => $request->shipping_country,
                    'shipping_address' => $request->shipping_address,
                    'shipping_address2' => $request->shipping_address2,
                    'shipping_city' => $request->shipping_city,
                    'shipping_state' => $request->shipping_state,
                    'shipping_zipcode' => $request->shipping_zipcode,
                ]);
            }

            // Create order items
            $cartItems->each(function ($item) use ($order) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price ?? $item->product->discountprice ?? $item->product->price,
                    'total' => $item->total_price,
                ]);
            });

            // Add prescription if exists
            if ($prescription) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $prescription->product_id,
                    'quantity' => 1,
                    'price' => $prescription->total_price,
                    'total' => $prescription->total_price,
                    'prescription_id' => $prescription->id,
                ]);

                $prescription->update(['status' => 'processing']);
            }

            // Clear cart and prescription session
            Cart::where('user_id', $userId)
                ->orWhere('session_id', $sessionId)
                ->delete();

            $request->session()->forget('prescription_id');

            // Send emails with error handling
            try {
                // Queue emails for better performance
                Mail::to(config('mail.admin_email'))
                    ->queue(new AdminOrderNotification($order));

                Mail::to($order->email)
                    ->queue(new CustomerOrderConfirmation($order));
            } catch (\Exception $e) {
                \Log::error("Order #{$order->order_number} email failed: " . $e->getMessage());
                // Continue even if email fails
            }

            return redirect()->route('frontend.orderComplete')
                ->with('success', 'Order placed successfully!')
                ->with('order_number', $order->order_number);
        });
    }
}
