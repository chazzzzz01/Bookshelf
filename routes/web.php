<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Redirect the home page to the books list
Route::get('/', function () {
    return redirect()->route('books.index');
});

// Group routes that require authentication
Route::middleware(['auth'])->group(function () {

    /*
     * Resource route for Books
     *
     * This single line automatically creates:
     * GET    /books           → books.index   → BookController@index
     * GET    /books/create    → books.create  → BookController@create
     * POST   /books           → books.store   → BookController@store
     * GET    /books/{book}    → books.show    → BookController@show
     * GET    /books/{book}/edit → books.edit  → BookController@edit
     * PUT    /books/{book}    → books.update  → BookController@update
     * DELETE /books/{book}    → books.destroy → BookController@destroy
     */
    Route::resource('books', BookController::class);
});
    
});

require __DIR__.'/auth.php';
