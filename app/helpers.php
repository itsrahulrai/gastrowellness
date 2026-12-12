<?php

if (!function_exists('base_public_url')) {

    function base_public_url($path = '')
    {
        return url('/public') . '/' . ltrim($path, '/');
    }

}

if (!function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return \App\Models\Setting::where('key', $key)->value('value') ?? $default;
    }
}

if (!function_exists('money')) {
    function money(float $amount): string
    {
        $decimals = (abs($amount - round($amount)) < 0.001) ? 0 : 2;
        return setting('currency_symbol', '₹') . number_format($amount, $decimals);
    }
}

if (!function_exists('money_num')) {
    function money_num(float $amount): string
    {
        $decimals = (abs($amount - round($amount)) < 0.001) ? 0 : 2;
        return number_format($amount, $decimals);
    }
}

if (!function_exists('storage_url')) {
    function storage_url(?string $path, string $default = ''): string
    {
        if (!$path) return $default;
        return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
    }
}
