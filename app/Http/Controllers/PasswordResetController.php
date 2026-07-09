<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PasswordResetController extends Controller
{
    /**
     * Display the form to request a password reset directly.
     */
    public function showResetForm()
    {
        return view('forgot-password');
    }

    /**
     * Reset the given user's password directly without verification.
     */
    public function resetDirectly(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();
        
        $user->forceFill([
            'password' => Hash::make($request->password)
        ])->save();

        return redirect()->route('login')->with('status', 'Your password has been successfully reset.');
    }
}
