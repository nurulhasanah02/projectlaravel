<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortofolioController;

Route::get('/', [PortofolioController::class, 'beranda'])->name('beranda');

Route::get('/contact', [PortofolioController::class, 'contact'])->name('contact');

Route::get('/project', [PortofolioController::class, 'project'])->name('project');

// Untuk form contact (jika mau dipakai)
Route::post('/contact/send', function () {
    return back()->with('success', 'Pesan berhasil dikirim!');
})->name('contact.send');
