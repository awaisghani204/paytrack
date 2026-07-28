<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WifiAttendanceController;
use App\Http\Middleware\VerifyWifiRouterSecret;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
|
*/

Route::prefix('v1')->group(function () {
    // Wi-Fi Attendance Router Webhook Endpoint
    Route::post('/wifi/attendance', [WifiAttendanceController::class, 'handleWebhook'])
        ->middleware(VerifyWifiRouterSecret::class);
});
