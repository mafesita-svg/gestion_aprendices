<?php

use App\Http\Controllers\Api\AprendizApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('aprendices', AprendizApiController::class);