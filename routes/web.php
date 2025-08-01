<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseVideoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscribeTransactionController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Berikut adalah definisi semua route web aplikasi.
| Route dikelompokkan berdasarkan bagian: Public (Frontend), Authenticated (User),
| dan Admin Area (Teacher/Owner).
*/

// =======================
// FRONTEND ROUTES (Public)
// =======================
Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/details/{course:slug}', [FrontController::class, 'details'])->name('front.details');
Route::get('/category/{category:slug}', [FrontController::class, 'category'])->name('front.category');
Route::get('/pricing', [FrontController::class, 'pricing'])->name('front.pricing');

// =======================
// AUTHENTICATED ROUTES
// =======================
Route::middleware('auth')->group(function () {

    // ======= PROFILE ROUTES =======
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ======= FRONTEND USER FEATURES =======

    // Checkout halaman hanya untuk owner
    Route::get('/checkout', [FrontController::class, 'checkout'])
    ->middleware('role:owner')
    ->name('front.checkout');

    // Proses checkout hanya untuk student
    Route::post('/checkout/store', [FrontController::class, 'checkout_store'])
        ->middleware('role:owner|student')
        ->name('front.checkout.store');

    // Halaman belajar hanya untuk student, teacher, dan owner
    Route::get('/learning/{course:slug}/{courseVideo:id}', [FrontController::class, 'learning'])
        ->middleware('role:student|teacher|owner')
        ->name('front.learning');

    // ======= DASHBOARD (All Roles) =======
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ======= ADMIN AREA (Teacher / Owner) =======
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:teacher|owner')
        ->group(function () {

            // === CATEGORY ROUTES (only owner) ===
            Route::resource('categories', CategoryController::class)
                ->middleware('role:owner');

            // === TEACHER ROUTES (only owner) ===
            Route::resource('teachers', TeacherController::class)
                ->middleware('role:owner');

            // === COURSE ROUTES (teacher & owner) ===
            Route::resource('courses', CourseController::class);

            // === SUBSCRIBE TRANSACTIONS (only owner) ===
            Route::resource('subscribe_transactions', SubscribeTransactionController::class)
                ->middleware('role:owner');

            // === COURSE VIDEO ROUTES ===
            Route::resource('course_video', CourseVideoController::class);

            // Edit video khusus
            Route::get('/course-videos/{video}/edit', [CourseVideoController::class, 'edit'])
                ->name('course_video.edit');

            // Tambah video ke course tertentu
            Route::get('/add/video/{course:id}', [CourseVideoController::class, 'create'])
                ->name('course.add_video');

            // Simpan video ke course tertentu
            Route::post('/add/video/save/{course:id}', [CourseVideoController::class, 'store'])
                ->name('course.add_video.save');
        });
});

// =======================
// AUTH ROUTES
// =======================
require __DIR__ . '/auth.php';