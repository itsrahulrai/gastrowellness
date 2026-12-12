<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('shiprocket:test', function (\App\Services\ShiprocketService $shiprocket) {
    $this->info('Testing Shiprocket API credentials...');
    $res = $shiprocket->testConnection();

    $this->table(
        ['Key', 'Value'],
        [
            ['Base URL', $res['base_url'] ?? 'N/A'],
            ['Email', $res['email'] ?: '<NOT SET>'],
            ['Pickup Location', $res['pickup_location'] ?? 'N/A'],
            ['Status', $res['success'] ? 'SUCCESS' : 'FAILED'],
            ['Message', $res['message'] ?? 'N/A'],
            ['Token Preview', $res['token_preview'] ?? 'N/A'],
        ]
    );

    if ($res['success']) {
        $this->info('Shiprocket connection verified successfully!');
        return 0;
    }

    $this->error('Shiprocket connection failed. Please check the message above.');
    return 1;
})->purpose('Test and verify Shiprocket credentials and API connectivity');
