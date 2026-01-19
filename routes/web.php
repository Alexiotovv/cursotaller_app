<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistroController;

Route::get('/', function () {
    return redirect()->route('registros.index');
});

Route::resource('registros', RegistroController::class);