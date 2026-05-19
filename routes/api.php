<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// AUTH
Route::post('/register', [AuthController::class, 'Register']);
Route::post('/login', [AuthController::class, 'Login']);
// MIDTRANS WEBHOOK
Route::post(
    '/payment/notification',
    [TransactionController::class, 'paymentNotification']
);
// PUBLIC BOOKS
Route::apiResource('books', BookController::class)
    ->only(['index', 'show']);
Route::apiResource('authors', AuthorController::class)
    ->only(['index', 'show']);
Route::apiResource('genres', GenreController::class)
    ->only(['index', 'show']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:api'])->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'Logout']);

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin'])->group(function () {

        Route::get('/users', [UserController::class, 'index']);
        Route::delete('/users/{id}', [UserController::class, 'destroy']);

        Route::apiResource('books', BookController::class)
            ->only(['store', 'update', 'destroy']);

        Route::apiResource('authors', AuthorController::class)
            ->only(['store', 'update', 'destroy']);

        Route::apiResource('genres', GenreController::class)
            ->only(['store', 'update', 'destroy']);

        Route::apiResource('transactions', TransactionController::class)
            ->only(['index', 'destroy']);

        Route::put('/transactions/{id}/payment-status', [TransactionController::class, 'updatePaymentStatus']);

 Route::get('/admin/chats', [ChatController::class, 'getAllConversations']);
    Route::get('/admin/chats/{id}/messages', [ChatController::class, 'getConversationMessages']);
    Route::post('/admin/chats/message', [ChatController::class, 'sendMessage']);
    });

    /*
    |--------------------------------------------------------------------------
    | CUSTOMER
    |--------------------------------------------------------------------------
    */


    Route::middleware(['role:customer'])->group(function () {

    Route::get('/chat/conversation', [ChatController::class, 'getOrCreateConversation']);
    Route::post('/chat/message', [ChatController::class, 'sendMessage']);
    Route::get('/chat/messages/{conversationId}', [ChatController::class, 'getMessages']);

        Route::get(
            '/my-transactions',
            [TransactionController::class, 'myTransactions']
        );

        Route::apiResource('transactions', TransactionController::class)
            ->only(['store', 'show', 'update']);

        Route::post(
            '/transactions/{id}/payment',
            [TransactionController::class, 'createPayment']
        );
    });
});
