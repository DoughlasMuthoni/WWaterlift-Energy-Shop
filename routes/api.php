<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// PesaPal IPN callback — excluded from CSRF in bootstrap/app.php
Route::post('/pesapal/callback', [OrderController::class, 'handleCallback'])
    ->name('pesapal.callback');
