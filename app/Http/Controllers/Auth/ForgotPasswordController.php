<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'login' => 'required|string|max:150',
        ], [
            'login.required' => 'Please enter your registered email address or phone number.',
        ]);

        $key = 'forgot-password.' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors([
                'login' => 'Too many reset requests. Please try again in ' . RateLimiter::availableIn($key) . ' seconds.',
            ]);
        }

        $identifier = trim((string) $request->input('login'));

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

        RateLimiter::hit($key);

        if (!$user) {
            return back()->withErrors([
                'login' => 'We could not find an account with that email address or phone number.',
            ])->withInput();
        }

        if (empty($user->email)) {
            return back()->withErrors([
                'login' => 'No email address is linked to this phone number. Please contact support.',
            ])->withInput();
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token'      => Hash::make($token),
                'created_at' => Carbon::now(),
            ]
        );

        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        try {
            Mail::to($user->email)->send(new ResetPasswordMail($user, $resetUrl));
        } catch (\Throwable $e) {
            Log::error('Password reset email failed: ' . $e->getMessage(), ['email' => $user->email]);
            return back()->withErrors([
                'login' => 'Unable to send reset email right now. Please try again shortly.',
            ])->withInput();
        }

        return back()->with('status', 'We have emailed your password reset link to ' . $user->email . '!');
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token'    => 'required|string',
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'This password reset token is invalid.'])->withInput($request->only('email'));
        }

        if ($record->created_at && Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'This password reset link has expired. Please request a new one.'])->withInput($request->only('email'));
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Account not found.'])->withInput($request->only('email'));
        }

        $user->update([
            'password' => $request->password,
        ]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('status', 'Your password has been reset successfully! Please sign in.');
    }
}
