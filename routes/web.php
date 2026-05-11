<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\MailboxController;
use App\Http\Controllers\OtpController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLanding'])->name('home');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login/google', [AuthController::class, 'googleLogin'])->name('login.google');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/otp/{method}', [OtpController::class, 'showRequest'])->name('otp.request');
Route::post('/otp/{method}', [OtpController::class, 'send'])->name('otp.send');
Route::get('/verify-otp', [OtpController::class, 'showVerify'])->name('otp.verify');
Route::post('/verify-otp', [OtpController::class, 'verify'])->name('otp.check');

Route::get('/dashboard', [MailboxController::class, 'dashboard'])->name('dashboard');
Route::get('/mailbox', [MailboxController::class, 'index'])->name('mailbox');
Route::post('/mailbox/send', [MailboxController::class, 'send'])->name('mailbox.send');
Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot');
Route::post('/chatbot/reply', [ChatbotController::class, 'reply'])->name('chatbot.reply');
