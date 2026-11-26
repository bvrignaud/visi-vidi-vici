<?php

declare(strict_types=1);

use App\Http\Controllers;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
|
*/

// Route::get('/', function () {
//    return Inertia::render('Welcome', [
//        'canLogin' => Route::has('login'),
//        'canRegister' => Route::has('register'),
//        'laravelVersion' => Application::VERSION,
//        'phpVersion' => PHP_VERSION,
//    ]);
// });
Route::get('/', [Controllers\HomeController::class, 'index'])->name('home');

// Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
//    return Inertia::render('Dashboard');
// })->name('dashboard');

Route::get('/contact', [Controllers\ContactController::class, 'index'])->name('contact');
Route::post('/contact', [Controllers\ContactController::class, 'send'])->name('contact.send')
    ->middleware([HandlePrecognitiveRequests::class, 'throttle:contact']);

Route::get('/mentions-legales', function () {
    return Inertia::render('MentionsLegales');
})->name('mentions-legales');

Route::middleware(['auth:sanctum', 'verified'])->group(function (): void {
    // Admin routes
    Route::middleware('admin')->group(function (): void {
        Route::get('/spots/create', [Controllers\SpotsController::class, 'create'])->name('spots.create');
        Route::post('/spots/create', [Controllers\SpotsController::class, 'store'])->name('spots.store');
        Route::patch('/spots/{spot}', [Controllers\SpotsController::class, 'update'])->name('spots.update');

        Route::prefix('admin')->name('admin.')->group(function (): void {
            Route::get('users', [Controllers\AdminController::class, 'users'])->name('users');
            Route::delete('users/{user}', Controllers\Admin\Users\DeleteUserController::class)->name('users.destroy');
        });
    });
});

Route::get('spots', [Controllers\HomeController::class, 'index'])->name('spots.index');
Route::get('spots/{spot}', [Controllers\SpotsController::class, 'show'])->name('spots.show');

Route::get('webcams', [Controllers\WebcamsController::class, 'index'])->name('webcams.index');
