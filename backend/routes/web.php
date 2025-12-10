<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Laravel API is running successfully',
        'timestamp' => now()
    ]);
});
