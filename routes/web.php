<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AdminController;

Route::get('/', [TicketController::class, 'index'])->name('home');

Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
Route::get('/tickets/search', [TicketController::class, 'search'])->name('tickets.search');
Route::get('/tickets/{id}', [TicketController::class, 'show'])->name('tickets.show');

Route::middleware('auth')->group(function () {
    Route::get('/orders/create/{ticketId}', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/payment/{orderId}', [OrderController::class, 'payment'])->name('orders.payment');
    Route::post('/orders/payment/{orderId}', [OrderController::class, 'processPayment'])->name('orders.processPayment');
    Route::get('/orders/confirmation/{orderId}', [OrderController::class, 'confirmation'])->name('orders.confirmation');
    Route::get('/orders/download/{orderId}', [OrderController::class, 'downloadConfirmation'])->name('orders.download');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/tickets', [AdminController::class, 'tickets'])->name('tickets');
    Route::get('/tickets/create', [AdminController::class, 'createTicket'])->name('tickets.create');
    Route::post('/tickets', [AdminController::class, 'storeTicket'])->name('tickets.store');
    Route::get('/tickets/{id}/edit', [AdminController::class, 'editTicket'])->name('tickets.edit');
    Route::put('/tickets/{id}', [AdminController::class, 'updateTicket'])->name('tickets.update');
    Route::delete('/tickets/{id}', [AdminController::class, 'deleteTicket'])->name('tickets.delete');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::post('/orders/{id}/confirm', [AdminController::class, 'confirmOrder'])->name('orders.confirm');
    Route::post('/orders/{id}/cancel', [AdminController::class, 'cancelOrder'])->name('orders.cancel');
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::post('/transactions/{id}/confirm', [AdminController::class, 'confirmTransaction'])->name('transactions.confirm');
    Route::post('/transactions/{id}/cancel', [AdminController::class, 'cancelTransaction'])->name('transactions.cancel');
});

require __DIR__.'/auth.php';
