<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Agent\AgentController;
use App\Http\Controllers\TicketReplyController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\ChangePasswordController;
use App\Http\Controllers\TicketAttachmentController;


// Default Home Page
Route::get('/', function () {

    if (auth()->check()) {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'agent') {
            return redirect()->route('agent.dashboard');
        }

        if ($role === 'customer') {
            return redirect()->route('customer.dashboard');
        }

        abort(403, 'Invalid User Role');
    }

    return redirect()->route('login');
});


// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendOtp'])
        ->name('password.email');

    Route::get('/verify-otp', [PasswordResetController::class, 'showOtpForm'])
        ->name('otp.form');

    Route::post('/verify-otp', [PasswordResetController::class, 'verifyOtp'])
        ->name('otp.verify');

    Route::get('/change-password', [PasswordResetController::class, 'showChangePasswordForm'])
        ->name('password.change.form');

    Route::post('/change-password', [PasswordResetController::class, 'updatePassword'])
        ->name('password.change');

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.authenticate');
});


// Protected Routes
Route::middleware('auth')->group(function () {

    // Ticket Conversation Routes
    Route::get('/tickets/{id}/conversation', [
        TicketReplyController::class,
        'show'
    ])->name('tickets.conversation');

    Route::post('/tickets/{id}/reply', [
        TicketReplyController::class,
        'store'
    ])->name('tickets.reply');

    Route::post('/tickets/{id}/attachments', [TicketAttachmentController::class, 'store'])
        ->name('tickets.attachments.store');

    Route::get('/attachments/{id}/download', [
        TicketAttachmentController::class,
        'download'
    ])->name('tickets.attachments.download');


    // Agent Routes
    Route::middleware('role:agent')->group(function () {

        Route::get('/agent/dashboard', function () {
            return view('agent.dashboard');
        })->name('agent.dashboard');

        Route::get('/agent/tickets', [
            AgentController::class,
            'tickets'
        ])->name('agent.tickets');

        Route::post('/agent/tickets/{id}/update-status', [
            AgentController::class,
            'updateStatus'
        ])->name('agent.tickets.updateStatus');
    });


    // Customer Routes
    Route::middleware('role:customer')->group(function () {

        Route::get('/change-password', [ChangePasswordController::class, 'index'])
            ->name('customer.password');

        Route::post('/change-password', [ChangePasswordController::class, 'update'])
            ->name('customer.password.update');

        Route::get('/profile', [ProfileController::class, 'index'])
            ->name('customer.profile');

        Route::post('/profile/update', [ProfileController::class, 'update'])
            ->name('customer.profile.update');

        Route::get('/customer/dashboard', function () {
            return view('customer.dashboard');
        })->name('customer.dashboard');

        Route::get('/customer/tickets', [
            CustomerController::class,
            'tickets'
        ])->name('customer.tickets');

        Route::post('/customer/tickets', [
            CustomerController::class,
            'storeTicket'
        ])->name('customer.tickets.store');
    });


    // Admin Routes
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/dashboard', [
            AdminController::class,
            'dashboard'
        ])->name('admin.dashboard');

        Route::get('/admin/users', [
            AdminController::class,
            'users'
        ])->name('admin.users');

        Route::get('/admin/agents', [
            AdminController::class,
            'agents'
        ])->name('admin.agents');

        Route::post('/admin/agents', [
            AdminController::class,
            'storeAgent'
        ])->name('admin.agents.store');

        Route::get('/admin/tickets', [
            AdminController::class,
            'tickets'
        ])->name('admin.tickets');

        Route::post('/admin/tickets/{id}/assign', [
            AdminController::class,
            'assignAgent'
        ])->name('admin.tickets.assign');

        Route::get('/admin/reports', [
            AdminController::class,
            'reports'
        ])->name('admin.reports');

        Route::get('/admin/settings', [
            AdminController::class,
            'settings'
        ])->name('admin.settings');

        Route::post('/admin/settings/update', [
            AdminController::class,
            'updateSettings'
        ])->name('admin.settings.update');
    });


    // Logout
    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');

});
