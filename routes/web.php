<?php

use App\Http\Controllers\OgrenciController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('ogrenciler.index');
});

Route::resource('ogrenciler', OgrenciController::class)
    ->parameters(['ogrenciler' => 'ogrenci']);
