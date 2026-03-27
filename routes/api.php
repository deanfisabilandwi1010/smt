<?php

use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'service' => 'smtnew',
        'status' => 'ok',
    ]);
});

Route::middleware(['erp.header.validate'])->group(function () {
    Route::get('/erp/e-arsip/test', function () {
        return response()->json([
            'message' => 'Akses ERP diterima',
            'service' => 'smtnew',
        ]);
    });
});
