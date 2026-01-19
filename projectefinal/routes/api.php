<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PizzaController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderItemController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\CategoryController;

/* LOGIN I REGISTRE */
Route::post('/login', [AuthController::class, 'login']);      // Iniciar sessió
Route::post('/register', [AuthController::class, 'register']); // Crear compte
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

/* PIZZES */
Route::get('/pizzas', [PizzaController::class, 'index']);     // Veure totes les pizzes
Route::get('/pizzas/{id}', [PizzaController::class, 'show']); // Veure una pizza

/* CATEGORIES */
Route::get('/categories', [CategoryController::class, 'index']); // Veure categories

/* REVIEWS */
Route::get('/pizzas/{id}/reviews', [ReviewController::class, 'index']); // Veure estrelles/comentaris

/* RUTES AMB LOGIN */
Route::middleware('auth:sanctum')->group(function () {

    // Saber quin usuari està loguejat
    Route::get('/user', fn (Request $request) => $request->user());

    // Afegir una review
    Route::post('/reviews', [ReviewController::class, 'store']);

    // Comandes
    Route::get('/orders', [OrderController::class, 'index']);      // Veure comandes
    Route::post('/orders', [OrderController::class, 'store']);    // Crear comanda
    Route::get('/orders/{id}', [OrderController::class, 'show']); // Veure una comanda
    Route::post('/orders/{id}/finalize', [OrderController::class, 'finalize']); // Finalitzar

    // Items del carret
    Route::post('/order-items', [OrderItemController::class, 'store']);
    Route::delete('/order-items/{id}', [OrderItemController::class, 'destroy']);
});
