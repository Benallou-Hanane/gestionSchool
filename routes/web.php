<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\ProspectController;


Route::get('/', [ProspectController::class, 'index'])->name('prospects.index');
Route::post('/', [ProspectController::class, 'store'])->name('prospects.store');

