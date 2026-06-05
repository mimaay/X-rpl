<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Halaman utama (root) menampilkan profil Yemima
Route::get('/', [ProfileController::class, 'showProfile']);