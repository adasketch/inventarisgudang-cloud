<?php

use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ItemController::class, 'home'])->name('home');

Route::resource('items', ItemController::class);
