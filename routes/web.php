<?php

use App\Livewire\Home;
use App\Livewire\Counter;
use App\Livewire\TrackingResult;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', Home::class)->name('home');
Route::get('/tracking-result/{nomor_surat}', TrackingResult::class)->name('tracking.result');
Route::get('/counter', Counter::class);
