<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Coupon;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        // Remove items that have been deleted from database
        $validCart = [];
        $changed = false;
        foreach ($cart as $key => $item) {
            if (Product::where('id', $item['id'])->exists()) {
                $validCart[$key] = $item;
            } else {
                $changed = true;
            }
        }

        if ($changed) {
            session()->put('cart', $validCart);
            $cart = $validCart;
            session()->flash('error', 'Some items in your cart are no longer available and have been removed.');
        }
        
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        $discount = 0;
        $coupon = session()->get('coupon');
        if ($coupon) {
            if ($coupon['type'] == 'percent') {
                $discount = $subtotal * ($coupon['value'] / 100);
            } else {
                $discount = $coupon['value'];
            }
            if ($discount > $subtotal) {
                $discount = $subtotal;
            }
        }
        
        $tax = ($subtotal - $discount) * 0.11; // 11% PPN on discounted amount
        $total = ($subtotal - $discount) + $tax;
        
        return view('cart', compact('cart', 'subtotal', 'discount', 'tax', 'total', 'coupon'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        $cart = session()->get('cart', []);

        $currentQty = isset($cart[$product->id]) ? $cart[$product->id]['quantity'] : 0;
        $requestedQty = $request->quantity;

        if (($currentQty + $requestedQty) > $product->stock) {
            if ($request->wantsJson()) {
                return response()->json([
                    'error' => 'Cannot add to cart. Only ' . $product->stock . ' items available in stock.'
                ]);
            }
            return redirect()->back()->with('error', 'Cannot add to cart. Only ' . $product->stock . ' items available in stock.');
        }

        // If product already exists in cart, update quantity
        if(isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $request->quantity;
        } else {
            // Otherwise add new item
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $request->quantity,
                'image' => $product->image,
                'id' => $product->id
            ];
        }

        session()->put('cart', $cart);
        
        if ($request->wantsJson()) {
            $cartCount = array_sum(array_column($cart, 'quantity'));
            $cartTotal = array_reduce($cart, function($carry, $item) {
                return $carry + ($item['price'] * $item['quantity']);
            }, 0);
            
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully!',
                'cartCount' => $cartCount,
                'cartTotal' => number_format($cartTotal, 0, ',', '.')
            ]);
        }
        
        // Return back with a success message
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart');
        $product = Product::findOrFail($request->product_id);

        if ($request->quantity > $product->stock) {
            return redirect()->back()->with('error', 'Cannot update cart. Only ' . $product->stock . ' items available in stock.');
        }

        if(isset($cart[$request->product_id])) {
            $cart[$request->product_id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        return redirect()->back();
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required'
        ]);

        $cart = session()->get('cart');

        if(isset($cart[$request->product_id])) {
            unset($cart[$request->product_id]);
            session()->put('cart', $cart);
        }

        return redirect()->back();
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        $coupon = Coupon::where('code', strtoupper($request->code))->where('is_active', true)->first();

        if (!$coupon) {
            return redirect()->back()->with('error', 'Invalid or expired coupon code.');
        }

        // Calculate current subtotal
        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Prevent applying fixed discount larger than the subtotal
        if ($coupon->type == 'fixed' && $subtotal < $coupon->value) {
            return redirect()->back()->with('error', 'Minimum purchase to use this coupon is Rp ' . number_format($coupon->value, 0, ',', '.'));
        }

        session()->put('coupon', [
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value
        ]);

        return redirect()->back()->with('coupon_success', 'Coupon applied successfully!');
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        return redirect()->back()->with('coupon_success', 'Coupon removed successfully!');
    }
}
