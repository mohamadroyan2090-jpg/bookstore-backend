<?php

// use App\Http\Controllers\AuthController;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\BookController;
// use App\Http\Controllers\GenreController;
// use App\Http\Controllers\AuthorController;
// use App\Http\Controllers\TransactionController;

// Route::middleware('cors')->group(function () {
//     Route::get('/user', function (Request $request) {
//         return $request->user();
//     })->middleware('auth:sanctum');

//     Route::post('register',[AuthController::class,'register']);
//     Route::post('login',[AuthController::class,'login']);
//     Route::post('logout',[AuthController::class,'logout'])->middleware('auth:api');

//     // Public routes for getting data (no authentication required)
//     Route::get('/genres', [GenreController::class, 'index']);
//     Route::get('/authors', [AuthorController::class, 'index']);
//     Route::get('/books', [BookController::class, 'index']);

//     Route::middleware('auth:api')->group(function () {
//         //admin
//         Route::middleware('role:admin')->group(function () {
//             Route::post('/genres', [GenreController::class, 'store']);
//             Route::put('/genres/{id}', [GenreController::class, 'update']);
//             Route::delete('/genres/{id}', [GenreController::class, 'destroy']);

//             Route::post('/authors', [AuthorController::class, 'store']);
//             Route::put('/authors/{id}', [AuthorController::class, 'update']);
//             Route::delete('/authors/{id}', [AuthorController::class, 'destroy']);

//             Route::get('/transactions', [TransactionController::class, 'index']);
//             Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);
//         });

//         //customer
//         Route::middleware('role:customer')->group(function(){
//             Route::post('/transactions', [TransactionController::class, 'store']);
//             Route::get('/transactions/{id}', [TransactionController::class, 'show']);
//             Route::put('/transactions/{id}', [TransactionController::class, 'update']);
//         });
//     });
// });
