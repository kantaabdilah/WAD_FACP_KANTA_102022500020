<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaketRentalController;
Route::get('/', [PaketRentalController::class, 'index']); 
Route::resource('rental', PaketRentalController::class);