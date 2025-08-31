<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UmkmController;
use App\Http\Controllers\HomeController;

// halaman home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Daftar UMKM
Route::get('/umkm', [UmkmController::class, 'index'])->name('umkm.index');
// Detail UMKM
Route::get('/umkm/{id}', [UmkmController::class, 'show'])->name('umkm.show');

// ===== USER =====
Route::get('/about', function () {
    return view('user.about.about');
});

Route::get('/service', function () {
    return view('user.service.service');
});

Route::get('/cardumkm', function () {
    return view('user.umkm.cardumkm');
});

Route::get('/katalog', function () {
    return view('user.katalog.katalog');
})->name('katalog');

Route::get('/umkmdetail', function () {
    return view('user.umkm.umkmdetail');
});

Route::get('/cardkatalog', function () {
    return view('user.katalog.cardkatalog');
});

// ===== ADMIN =====
// login admin
Route::view('/admin/login', 'admin.login.login')->name('admin.login');

// UMKM admin
Route::get('/admin/umkm', function () {
    return view('admin.umkm.umkm');
})->name('admin.umkm');

// Dashboard admin
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

// Setting/Form admin
Route::get('/admin/form', function () {
    return view('admin.setting.form');
})->name('admin.form');

// Tentang admin
Route::get('/admin/tentang', function () {
    return view('admin.about.tentang');
})->name('admin.tentang');

// Sidebar admin
Route::get('/admin/sidebar', function () {
    return view('admin.partials.sidebar');
})->name('admin.sidebar');

Route::get('/admin/katalog', function () {
    return view('admin.katalog.katalogsetting');
})->name('admin.katalog');

Route::get('/admin/home', function () {
    return view('admin.home.homesetting');
})->name('admin.home');

// Tambah UMKM admin
Route::get('/admin/tambahumkm', function () {
    return view('admin.umkm.tambahumkm');
})->name('umkm.tambahumkm');

// Tambah katalog admin
Route::get('/admin/katalog/tambahkatalog', function () {
    return view('admin.katalog.tambahkatalog');
})->name('tambahkatalog');