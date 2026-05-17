<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LieuxController;

Route::get('/', function () {
    return redirect()->route('lieux.index');
});

Route::resource('lieux', LieuxController::class);
