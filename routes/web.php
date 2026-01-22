<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return redirect()->route('invoices.index');
});

// Invoice routes
Route::resource('invoices', InvoiceController::class);
Route::get('invoices/search/query', [InvoiceController::class, 'search'])->name('invoices.search');

// Payment routes
Route::post('invoices/{invoice}/payments', [PaymentController::class, 'store'])->name('payments.store');
Route::delete('payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

// Notification routes
Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::post('notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
Route::get('notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');