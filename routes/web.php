<?php

use App\Http\Controllers\PrestamoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/prestamos');
Route::resource('prestamos', PrestamoController::class)->except(['show']);