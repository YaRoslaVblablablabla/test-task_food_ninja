<?php

use App\Http\Controllers\LinkController;
use Illuminate\Support\Facades\Route;

Route::get('/link/{code}', [LinkController::class, 'checkLink']);