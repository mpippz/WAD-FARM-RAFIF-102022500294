<?php

use App\Http\Controllers\AsetController;
use App\Http\Controllers\DepartemenController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/aset');

Route::resource('aset', AsetController::class)->except('show');
Route::resource('departemen', DepartemenController::class)->except('show');
