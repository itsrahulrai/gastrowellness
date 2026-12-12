<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function showForm() {
        return view('auth.register');
    }

    public function register(Request $request) {
        if ($request->has('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->email))]);
        }

        $data = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:100', "regex:/^[a-zA-Z\s.\-']+$/"],
            'email'    => ['required', 'email', 'max:150', 'regex:/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,10}$/', 'unique:users'],
            'phone'    => 'required|string|max:15|unique:users',
            'password' => 'required|min:8|confirmed',
        ], [
            'name.regex'  => 'Full name must contain letters only (no numbers).',
            'email.regex' => 'Please enter a valid email address (e.g. name@gmail.com).',
        ]);

        $user = User::create($data);
        event(new Registered($user));
        $this->cartService->mergeTo($user->id);
        Auth::login($user);
        return redirect()->route('home')->with('success', 'Welcome to Gastro Wellness!');
    }
}
