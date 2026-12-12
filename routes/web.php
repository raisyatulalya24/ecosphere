<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\Student;
use Illuminate\Support\Facades\Route;

// ---------- Publik (Guest, Student, Admin) ----------
Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/jelajahi', [CatalogController::class, 'explore'])->name('explore');
Route::get('/ekosistem/{slug}', [CatalogController::class, 'ecosystem'])->name('ecosystems.show');
Route::get('/materi/{slug}', [CatalogController::class, 'material'])->name('materials.show');

// ---------- Autentikasi ----------
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Student ----------
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/simulator', [Student\SimulatorController::class, 'index'])->name('simulators.index');
    Route::get('/simulator/{slug}', [Student\SimulatorController::class, 'show'])->name('simulators.show');
    Route::post('/simulator/{slug}/simpan', [Student\ExperimentController::class, 'store'])->name('experiments.store');

    Route::get('/eksplorasi-saya', [Student\ExplorationController::class, 'index'])->name('my.index');
    Route::get('/eksperimen/{id}', [Student\ExperimentController::class, 'show'])->whereNumber('id')->name('experiments.show');
    Route::delete('/eksperimen/{id}', [Student\ExperimentController::class, 'destroy'])->whereNumber('id')->name('experiments.destroy');

    Route::get('/materi/{slug}/kuis', [Student\QuizController::class, 'show'])->name('quiz.show');
    Route::post('/materi/{slug}/kuis', [Student\QuizController::class, 'submit'])->name('quiz.submit');
    Route::get('/kuis/hasil/{id}', [Student\QuizController::class, 'result'])->whereNumber('id')->name('quiz.result');
});

// ---------- Admin ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('ecosystems', Admin\EcosystemController::class)->except('show');
    Route::resource('materials', Admin\MaterialController::class)->except('show');
    Route::resource('quizzes', Admin\QuizController::class);
    Route::resource('quizzes.questions', Admin\QuestionController::class)->shallow()->except(['index', 'show', 'create']);
    Route::patch('/toggle/{type}/{id}', [Admin\ToggleController::class, 'toggle'])->whereNumber('id')->name('toggle');
    Route::get('/simulasi', [Admin\SimulationController::class, 'index'])->name('simulations.index');
    Route::get('/simulasi/{simulation}/ubah', [Admin\SimulationController::class, 'edit'])->name('simulations.edit');
    Route::put('/simulasi/{simulation}', [Admin\SimulationController::class, 'update'])->name('simulations.update');
});
