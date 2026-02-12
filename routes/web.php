<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('registration');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::post('/login', [AuthController::class, 'login'])->name('login_submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/welcome', function () {
        return view('welcome_page');
    })->name('welcome');

    Route::prefix('users')->group(function () {
        // Add your user routes here
        Route::get('/contacts', [ContactsController::class, 'index'])->name('users.contacts');
        
        Route::get('/add-contact', function () {
            return view('add-contacts');
        })->name('contacts.add');

        Route::get('/edit-contact/{id}', [ContactsController::class, 'edit'])->name('contacts.edit');
        Route::put('/update-contact/{id}', [ContactsController::class, 'update'])->name('contacts.update');
        Route::delete('/delete-contact/{id}', [ContactsController::class, 'destroy'])->name('contacts.delete');
        Route::get('/search', [ContactsController::class, 'search'])->name('contacts.search');
        Route::post('/add-contact', [ContactsController::class, 'store'])->name('contacts.store');
    });
});
