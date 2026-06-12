<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $recentOrders = Order::with('items')->where('user_id', $user->id)->latest()->take(5)->get();
        return view('account.dashboard', compact('user', 'recentOrders'));
    }

    public function orders()
    {
        $orders = Order::with('items')->where('user_id', auth()->id())->latest()->paginate(10);
        return view('account.orders', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Order::with('items')->where('user_id', auth()->id())->findOrFail($id);
        return view('account.order-detail', compact('order'));
    }

    public function settings()
    {
        $user = auth()->user();
        return view('account.settings', compact('user'));
    }

    public function updateSettings(Request $request)
    {
        $user = auth()->user();

        // Handle Profile Update
        if ($request->has('first_name')) {
            $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'nullable|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            ]);

            $user->name = $request->first_name . ($request->last_name ? ' ' . $request->last_name : '');
            $user->email = $request->email;
            $user->save();

            return back()->with('success', 'Profile updated successfully.');
        }

        // Handle Password Update
        if ($request->has('current_password')) {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|min:8|confirmed',
            ]);

            if (Hash::check($request->current_password, $user->password)) {
                $user->password = Hash::make($request->new_password);
                $user->save();
                return back()->with('success', 'Password updated successfully.');
            } else {
                return back()->withErrors(['current_password' => 'Current password does not match.']);
            }
        }

        return back();
    }
}
