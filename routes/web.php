<?php

use App\Http\Controllers\Admin\DashboardBookController;
use App\Http\Controllers\Admin\DashboardBookReturnsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DashboardMemberController;
use App\Http\Controllers\Admin\DashboardOfficerController;
use App\Http\Controllers\Admin\DashboardProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Member\DashboardBookController as MemberDashboardBookController;
use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Member\DashboardProfileController as MemberDashboardProfileController;
use App\Http\Controllers\SesiController;
use App\Models\Member;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/',[HomeController::class, 'index']);
    Route::get('/informasi', [HomeController::class, 'informasi']);
    Route::get('/layanan', [HomeController::class, 'layanan']);
    Route::get('/pustakawan', [HomeController::class, 'pustakawan']);
    Route::get('/kontak', [HomeController::class, 'kontak']);
    Route::get('/login', [SesiController::class, 'index'])->name('login');
    Route::get('/login', [SesiController::class, 'index'])->name('login');
    Route::post('/login', [SesiController::class, 'login']);
    Route::get('/logout', [SesiController::class, 'logout']);
});

//admin
Route::middleware('auth:officer')->group( function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index']);
    Route::get('/admin/buku/create_slug', [DashboardBookController::class, 'checkSlug']);
    Route::resource('/admin/buku', DashboardBookController::class);
    Route::resource('/admin/peminjaman_buku', DashboardBookReturnsController::class);

    // laporan
    Route::get('/admin/data_buku', [DashboardController::class, 'booksData']);
    Route::get('/admin/data_buku/laporan_buku', [DashboardController::class, 'viewBooksPdf']);
    Route::get('/admin/data_peminjaman_buku', [DashboardController::class, 'booksLoanData']);
    Route::get('/admin/data_peminjaman_buku/laporan_pemimjaman_buku', [DashboardController::class, 'viewBooksLoanPdf']);
    Route::get('/admin/data_anggota', [DashboardController::class, 'membersData']);
    Route::get('/admin/data_anggota/laporan_anggota', [DashboardController::class, 'viewMembersPdf']);

    // manajemen akun
    //anggota
    Route::resource('/admin/akun_anggota', DashboardMemberController::class);
    Route::get('/admin/akun_anggota/edit_password/{slug}/edit', [DashboardMemberController::class, 'editPassword']);
    Route::put('/admin/akun_anggota/update/{id}', [DashboardMemberController::class, 'updatePassword']);
    //petugas
    Route::resource('/admin/akun_petugas', DashboardOfficerController::class);
    Route::get('/admin/akun_petugas/edit_password/{slug}/edit', [DashboardOfficerController::class, 'editPassword']);
    Route::put('/admin/akun_petugas/update/{id}', [DashboardOfficerController::class, 'updatePassword']);

    //manajemen profile
    Route::resource('/admin/profile', DashboardProfileController::class);
    Route::get('/admin/profile/edit_password/{slug}/edit', [DashboardProfileController::class, 'editPassword']);
    Route::put('/admin/profile/update/{id}', [DashboardProfileController::class, 'updatePassword']);

});

// anggota
Route::middleware('auth:member')->group(function () {
    Route::get('/anggota/dashboard',[MemberDashboardController::class, 'index']);
    Route::resource('/anggota/data_buku',MemberDashboardBookController::class);
    Route::get('/anggota/riwayat_anggota', [MemberDashboardController::class, 'history']);

    // manajemen profile
    Route::resource('/anggota/profil',MemberDashboardProfileController::class);
    Route::get('/anggota/profil/edit_password/{slug}/edit', [MemberDashboardProfileController::class, 'editPassword'])->name('profile.edit_password');
    Route::put('/anggota/profil/update/{id}', [MemberDashboardProfileController::class, 'updatePassword'])->name('profile.update_password');
});