<?php

use Illuminate\Support\Facades\Route;
use Modules\CustomerProfileCreateTicket\Http\Controllers\TicketController;

Route::group([
    'prefix' => 'customer-profile-ticket',
    'middleware' => ['web', 'auth']
], function () {
    Route::get('/create/{userId}', [TicketController::class, 'create'])
         ->name('customer-profile-ticket.create');
});
