<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function showForm() { return view('auth.login'); }

    public function login(Request $request) {
        $loginField = $request->has('login') ? 'login' : 'email';

        $request->validate([
            $loginField => 'required|string|max:150',
            'password'  => 'required|string',
        ], [
            $loginField . '.required' => 'Please enter your email address or phone number.',
        ]);

        $key = 'login.' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors([$loginField => 'Too many login attempts. Try again in ' . RateLimiter::availableIn($key) . ' seconds.']);
        }

        $identifier = trim((string) $request->input($loginField));

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $identifier)->first();
        } else {
            $digits = preg_replace('/[^0-9]/', '', $identifier);
            $last10 = strlen($digits) >= 10 ? substr($digits, -10) : $digits;

            $user = User::where('phone', $identifier)
                ->when($digits !== '', function ($query) use ($digits, $last10) {
                    $query->orWhere('phone', $digits)
                          ->orWhere('phone', $last10)
                          ->orWhere('phone', '+91' . $last10)
                          ->orWhere('phone', '91' . $last10);
                })
                ->first();
        }

        if ($user && Hash::check($request->password, $user->password)) {
            if (!$user->is_active) {
                return back()->withErrors([$loginField => 'Your account has been disabled.'])->withInput($request->only($loginField));
            }
            RateLimiter::clear($key);
            $this->cartService->mergeTo($user->id);
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }

        RateLimiter::hit($key);
        return back()->withErrors([$loginField => 'Invalid credentials.'])->withInput($request->only($loginField));
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // OTP Login
    public function showOtpForm() { return view('auth.otp'); }

    public function sendOtp(Request $request) {
        $request->validate(['phone' => 'required|string|max:15']);
        $user = User::where('phone', $request->phone)->first();
        if (!$user) {
            return back()->withErrors(['phone' => 'Phone number not registered.']);
        }

        $otp = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $user->update(['otp' => $otp, 'otp_expires_at' => now()->addMinutes(10)]);

        // TODO: Integrate SMS gateway (Twilio / MSG91)
        logger('OTP for ' . $user->phone . ': ' . $otp);

        return redirect()->route('login.otp.verify', ['phone' => $request->phone]);
    }

    public function verifyOtp(Request $request) {
        $request->validate(['phone' => 'required', 'otp' => 'required|string|size:6']);
        $user = User::where('phone', $request->phone)->first();

        if (!$user || !$user->isOtpValid() || $user->otp !== $request->otp) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        $user->update(['otp' => null, 'otp_expires_at' => null, 'phone_verified_at' => now()]);
        $this->cartService->mergeTo($user->id);
        Auth::login($user);
        return redirect()->route('home');
    }
}
