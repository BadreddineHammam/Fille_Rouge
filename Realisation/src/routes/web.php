<?php

use App\Http\Controllers\CalculatriceController;
use Illuminate\Support\Facades\Route;

Route::get('/calculatooor', [CalculatriceController::class, 'index']);
