<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        // Remove items that have been deleted from database
        $validCart = [];
        $changed = false;
        foreach ($cart as $key => $item) {
            if (\App\Models\Product::where('id', $item['id'])->exists()) {
                $validCart[$key] = $item;
            } else {
                $changed = true;
            }
        }

        if ($changed) {
            session()->put('cart', $validCart);
            $cart = $validCart;
        }
        
        if (empty($cart)) {
            return redirect()->route('cart')->with('success', 'Your cart is empty or items are no longer available.');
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
        
        return view('checkout', compact('cart', 'subtotal', 'discount', 'tax', 'total'));
    }

    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
        
        // Remove items that have been deleted from database
        $validCart = [];
        $changed = false;
        foreach ($cart as $key => $item) {
            if (\App\Models\Product::where('id', $item['id'])->exists()) {
                $validCart[$key] = $item;
            } else {
                $changed = true;
            }
        }

        if ($changed) {
            session()->put('cart', $validCart);
            $cart = $validCart;
        }

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Some items in your cart are no longer available.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'payment_method' => 'required|string'
        ]);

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

        $tax = ($subtotal - $discount) * 0.11;
        $total = ($subtotal - $discount) + $tax;

        DB::beginTransaction();

        try {
            // Create Order
            $order = new Order();
            $order->user_id = auth()->id();
            $order->name = $request->name;
            $order->address = $request->address;
            $order->phone = $request->phone;
            $order->notes = $request->notes;
            $order->payment_method = $request->payment_method;
            // Optionally we can store discounted subtotal or handle missing discount column
            $order->subtotal = $subtotal; // Saving original subtotal
            $order->tax = $tax;
            $order->total = $total;
            $order->save();

            // Create Order Items and Deduct Stock
            foreach ($cart as $item) {
                $product = \App\Models\Product::find($item['id']);
                
                if (!$product || $product->stock < $item['quantity']) {
                    throw new \Exception('Maaf, stok untuk produk ' . $item['name'] . ' tidak mencukupi.');
                }

                // Decrement stock
                $product->decrement('stock', $item['quantity']);

                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $item['id'];
                $orderItem->product_name = $item['name'];
                $orderItem->price = $item['price'];
                $orderItem->quantity = $item['quantity'];
                $orderItem->save();
            }

            DB::commit();

            // Clear Cart
            session()->forget('cart');

            return redirect()->route('success')->with('order_id', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('cart')->with('error', $e->getMessage());
        }
    }
}
