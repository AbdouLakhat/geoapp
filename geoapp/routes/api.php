<?php

use App\Http\Controllers\Api\LieuxApiController;

Route::get('/lieux/export/geojson', [LieuxApiController::class, 'geojson']);
Route::get('/lieux/proximite', [LieuxApiController::class, 'proximite']);

Route::apiResource('lieux', LieuxApiController::class)->names([
    'index'   => 'api.lieux.index',
    'store'   => 'api.lieux.store',
    'show'    => 'api.lieux.show',
    'update'  => 'api.lieux.update',
    'destroy' => 'api.lieux.destroy',
]);
