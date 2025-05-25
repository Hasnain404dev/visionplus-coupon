<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Prescription;
use App\Models\LensesPrescription;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Mail\AdminOrderNotification;
use App\Mail\CustomerOrderConfirmation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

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
        $order = Order::with([
            'items.product',
            'items.prescription', // Add this relationship
            'items.lensesPrescription' // Add this relationship
        ])->findOrFail($id);

        // Eager load prescriptions for all items at once
        $productIds = $order->items->pluck('product_id');

        $prescriptions = Prescription::whereIn('product_id', $productIds)
            ->where(function ($query) use ($order) {
                $query->where('user_id', $order->user_id)
                    ->orWhere('session_id', $order->session_id);
            })
            ->get()
            ->keyBy('product_id');

        $lensesPrescriptions = LensesPrescription::whereIn('product_id', $productIds)
            ->where(function ($query) use ($order) {
                $query->where('user_id', $order->user_id)
                    ->orWhere('session_id', $order->session_id);
            })
            ->get()
            ->keyBy('product_id');

        // Assign to items
        foreach ($order->items as $item) {
            $item->prescription = $prescriptions[$item->product_id] ?? null;
            $item->lensesPrescription = $lensesPrescriptions[$item->product_id] ?? null;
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
            'payment_option' => 'required',
        ], [
            'fname.required' => 'First name is required',
            'email.email' => 'Please enter a valid email address',
        ]);

        \Log::info('Lenses prescription session:', ['id' => $request->session()->get('lenses_prescription_id')]);

        return DB::transaction(function () use ($request, $validated) {
            $userId = Auth::id();
            $sessionId = session()->getId();

            $cartItems = Cart::with('product')
                ->where(function ($query) use ($userId, $sessionId) {
                    $userId ? $query->where('user_id', $userId)
                        : $query->where('session_id', $sessionId);
                })->get();

            $prescription = $request->session()->get('prescription_id')
                ? Prescription::find($request->session()->get('prescription_id'))
                : null;

            $lensPrescription = $request->session()->get('lenses_prescription_id')
                ? LensesPrescription::find($request->session()->get('lenses_prescription_id'))
                : null;

            if ($cartItems->isEmpty() && !$prescription && !$lensPrescription) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty',
                ]);
            }

            // Calculate total
            $totalAmount = $cartItems->sum('total_price')
                + optional($prescription)->total_price
                + optional($lensPrescription)->total_price;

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

            // Create/Update customer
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

            // If different shipping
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

            // Add all cart items
            $cartItems->each(function ($item) use ($order) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price ?? $item->product->discountprice ?? $item->product->price,
                    'total' => $item->total_price,
                ]);
            });

            // Add regular prescription if exists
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

            // Add lenses prescription if exists
            if ($lensPrescription) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $lensPrescription->product_id,
                    'quantity' => 1,
                    'price' => $lensPrescription->total_price,
                    'total' => $lensPrescription->total_price,
                    'lenses_prescription_id' => $lensPrescription->id,
                ]);
            }

            // Clear cart and sessions
            Cart::where('user_id', $userId)
                ->orWhere('session_id', $sessionId)
                ->delete();

            $request->session()->forget('prescription_id');
            $request->session()->forget('lenses_prescription_id');

            // Send emails
            try {
                Mail::to(config('mail.admin_email'))->send(new AdminOrderNotification($order));
                Mail::to($order->email)->send(new CustomerOrderConfirmation($order));
            } catch (\Exception $e) {
                \Log::error("Order #{$order->order_number} email failed: " . $e->getMessage());
            }

            return redirect()->route('frontend.orderComplete')
                ->with('success', 'Order placed successfully!')
                ->with('order_number', $order->order_number);
        });
    }
}
