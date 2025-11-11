<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('beranda'); })->name('beranda');
Route::get('/project', function () { return view('project'); })->name('project');
Route::get('/contact', function () { return view('contact'); })->name('contact');
