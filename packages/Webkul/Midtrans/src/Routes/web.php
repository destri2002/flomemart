<?php

use Illuminate\Support\Facades\Route;
use Webkul\Midtrans\Http\Controllers\MidtransController;

Route::controller(MidtransController::class)
    ->middleware('web')
    ->prefix('midtrans/payment')
    ->group(function () {
        Route::get('redirect', 'redirect')->name('midtrans.redirect');
        Route::get('finish', 'finish')->name('midtrans.finish');
        Route::get('cancel', 'cancel')->name('midtrans.cancel');
    });
