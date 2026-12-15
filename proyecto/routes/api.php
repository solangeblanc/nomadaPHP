<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ExcursionController;
Route::get('/excursiones', [ExcursionController::class, 'index']);
Route::get('/excursiones/{excursion}', [ExcursionController::class, 'show']);
Route::middleware('auth:sanctum')->get('/mis-reservas', [ExcursionController::class, 'bookings']);
