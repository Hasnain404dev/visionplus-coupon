<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\CouponCustomer;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class CouponService
{
    public function validate(string $code, $cartItems, $user = null)
    {
        $code = strtoupper(trim($code));
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            throw new \Exception('Invalid coupon code.');
        }

        if (!$coupon->status) {
            throw new \Exception('This coupon is disabled.');
        }

        $now = Carbon::now();

        if ($coupon->valid_from && $now->lt($coupon->valid_from)) {
            throw new \Exception('Coupon is not yet active.');
        }

        if ($coupon->valid_until && $now->gt($coupon->valid_until)) {
            throw new \Exception('Coupon has expired.');
        }

        if ($coupon->usage_limit && $coupon->usage_count >= $coupon->usage_limit) {
            throw new \Exception('Coupon usage limit has been reached.');
        }

        $cartTotal = $this->getCartTotal($cartItems);
        if ($coupon->min_order_amount && $cartTotal < $coupon->min_order_amount) {
            throw new \Exception("Minimum order amount of Rs. {$coupon->min_order_amount} is required.");
        }

        // User-specific check
        if ($user && $coupon->apply_on === 'user') {
            $allowed = CouponCustomer::where('coupon_id', $coupon->id)
                                     ->where('user_id', $user->id)
                                     ->exists();

            if (!$allowed && $coupon->user_id !== $user->id) {
                throw new \Exception('This coupon is not valid for your account.');
            }
        }

        // Per-user limit (from meta)
        $perUserLimit = $coupon->meta['per_customer_limit'] ?? null;
        if ($user && $perUserLimit) {
            $usedByUser = CouponUsage::where('coupon_id', $coupon->id)
                                     ->where('user_id', $user->id)
                                     ->count();
            if ($usedByUser >= $perUserLimit) {
                throw new \Exception('You have already used this coupon.');
            }
        }

        $discount = $this->calculateDiscount($coupon, $cartItems);
        $cartTotal = $this->getCartTotal($cartItems);
        $newTotal = max(0, $cartTotal - $discount); // Ensure total doesn't go negative

        return [
            'valid' => true,
            'coupon' => [
                'id' => $coupon->id,
                'code' => $coupon->code,
                'discount_type' => $coupon->discount_type,
                'discount_value' => $coupon->discount_value,
            ],
            'discount_amount' => round($discount, 2),
            'cart_total' => round($cartTotal, 2),
            'new_total' => round($newTotal, 2),
            'message' => 'Coupon applied successfully!'
        ];
    }

    public function calculateDiscount(Coupon $coupon, $cartItems)
    {
        $eligibleTotal = 0;

        foreach ($cartItems as $item) {
            // Handle both array format and object format
            $product = is_array($item) ? ($item['product'] ?? null) : ($item->product ?? null);
            $price = is_array($item) ? ($item['price'] ?? $item['total_price'] ?? 0) : ($item->price ?? $item->total_price ?? 0);
            $quantity = is_array($item) ? ($item['quantity'] ?? 1) : ($item->quantity ?? 1);
            
            if (!$product) continue;

            $applies = false;

            switch ($coupon->apply_on) {
                case 'cart':
                    $applies = true;
                    break;
                case 'category':
                    // Check if product belongs to the coupon's category
                    if ($coupon->category_id) {
                        $productCategories = is_array($product) ? ($product['categories'] ?? []) : ($product->categories ?? collect());
                        if (is_object($productCategories)) {
                            $applies = $productCategories->contains('id', $coupon->category_id);
                        } else {
                            $applies = in_array($coupon->category_id, array_column($productCategories, 'id'));
                        }
                    }
                    break;
                case 'product':
                    $productId = is_array($product) ? ($product['id'] ?? null) : ($product->id ?? null);
                    if ($coupon->product_id && $productId == $coupon->product_id) {
                        $applies = true;
                    }
                    break;
                case 'user':
                    $applies = true;
                    break;
            }

            if ($applies) {
                $eligibleTotal += $price * $quantity;
            }
        }

        if ($coupon->discount_type === 'percentage') {
            return round($eligibleTotal * ($coupon->discount_value / 100), 2);
        }

        return min($coupon->discount_value, $eligibleTotal);
    }

    public function apply(Coupon $coupon, $cartItems, $user = null, $orderId = null)
    {
        return DB::transaction(function () use ($coupon, $user, $orderId, $cartItems) {
            $coupon->increment('usage_count');

            $discount = $this->calculateDiscount($coupon, $cartItems);

            CouponUsage::create([
                'coupon_id' => $coupon->id,
                'user_id' => $user?->id,
                'order_id' => $orderId,
                'discount_amount' => $discount,
                'applied_on' => json_encode($cartItems)
            ]);

            return $discount;
        });
    }

    public function rollback(Coupon $coupon, $orderId)
    {
        $usage = CouponUsage::where('coupon_id', $coupon->id)
                            ->where('order_id', $orderId)
                            ->first();

        if ($usage) {
            $coupon->decrement('usage_count');
            $usage->delete();
        }
    }

    private function getCartTotal($cartItems)
    {
        return collect($cartItems)->sum(function ($item) {
            if (is_array($item)) {
                return ($item['price'] ?? $item['total_price'] ?? 0) * ($item['quantity'] ?? 1);
            } else {
                return ($item->price ?? $item->total_price ?? 0) * ($item->quantity ?? 1);
            }
        });
    }
}