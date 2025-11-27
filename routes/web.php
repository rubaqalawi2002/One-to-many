<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisterController::class, 'show'])->name('register.show');
    Route::post('register', [RegisterController::class, 'register'])->name('register');

    Route::get('login', [LoginController::class, 'show'])->name('login.show');
    Route::post('login', [LoginController::class, 'login'])->name('login');
});

Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', function () {
        return view('layout.layout');
    })->name('dashboard');


    
    Route::get('/lang/{lang}', function ($lang) {
    session(['locale' => $lang]);
    return redirect()->back();
})->name('change.lang');

    Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
    Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
    Route::post('/teachers/store', [TeacherController::class, 'store'])->name('teachers.store');
    Route::get('/teachers/edit/{id}', [TeacherController::class, 'edit'])->name('teachers.edit');
    Route::post('/teachers/update/{id}', [TeacherController::class, 'update'])->name('teachers.update');
    Route::get('/teachers/delete/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy');
    Route::get('/teachers/show/{id}', [TeacherController::class, 'show'])->name('teachers.show');
    Route::get('/teachers/search', [TeacherController::class, 'search'])->name('teachers.search');


    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/students/store', [StudentController::class, 'store'])->name('students.store');
    Route::get('/students/edit/{id}', [StudentController::class, 'edit'])->name('students.edit');
    Route::post('/students/update/{id}', [StudentController::class, 'update'])->name('students.update');
    Route::get('/students/delete/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
    Route::get('/students/show/{id}', [StudentController::class, 'show'])->name('students.show');
    Route::get('/students/search', [StudentController::class, 'search'])->name('students.search');
});
