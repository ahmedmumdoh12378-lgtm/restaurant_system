<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| المسارات (Routes)
|--------------------------------------------------------------------------
*/

// الصفحة العامة: منيو المطعم (متاحة لأي زائر)
Route::get('/', [HomeController::class, 'index'])->name('home');

// لوحة التحكم: كل المسارات دي محمية بـ auth middleware
Route::middleware('auth')->group(function () {
    // الداشبورد (Breeze بيعملها في العادي، وهنا بنسجلها بنفس الاسم)
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // مسارات البروفايل بتاعة Breeze (سيبتها زي ما هي عشان تفضل شغالة)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->group(function () {
        // الكاتيجوريز: GET للعرض، POST للإضافة، DELETE للحذف
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // الوجبات: GET للعرض، POST للإضافة، DELETE للحذف
        Route::get('/meals', [MealController::class, 'index'])->name('meals.index');
        Route::post('/meals', [MealController::class, 'store'])->name('meals.store');
        Route::delete('/meals/{meal}', [MealController::class, 'destroy'])->name('meals.destroy');
    });
});

// مسارات Breeze (login / register / logout / password reset / profile)
require __DIR__.'/auth.php';
