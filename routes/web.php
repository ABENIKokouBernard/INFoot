<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\GuestMiddleware;

Route::get('/', [MainController::class, 'home'])->name('home');

Route::middleware([GuestMiddleware::class])->group(
    function () {
        Route::get('/', [MainController::class, 'home'])->name('home');
        Route::get('/users/login', [AuthController::class, 'loginform'])->name('loginform');
        Route::get('/users/login', [AuthController::class, 'loginform'])->name('loginform');
        Route::post('/users/login', [AuthController::class, 'login'])->name('login');
    });
Route::get('/profile', [MainController::class, 'profile'])->name('profile')->middleware("auth");

Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
Route::post('/send-code', [AuthController::class, 'sendCode'])->name('password.code.send');

Route::get('/verify-code', [AuthController::class, 'showCodeForm'])->name('password.code.form');
Route::post('/verify-code', [AuthController::class, 'verifyCode'])->name('password.code.verify');

Route::get('/reset-password-form', [AuthController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');


Route::get('/teams/create', [TeamController::class, 'create'])->name('teams.create');
Route::post('/teams/create', [TeamController::class, 'store'])->name('teams.store');
Route::get('/teams/create', [TeamController::class, 'create'])->name('teams.create');
Route::get('/teams/index', [TeamController::class, 'index'])->name('teams.index');
Route::get('/teams/edit/{id}', [TeamController::class, 'edit'])->name('teams.edit');
Route::put('/teams/update/{id}', [TeamController::class, 'update'])->name('teams.update');
Route::get('/teams/{team}', [TeamController::class, 'show'])->name('teams.show');
Route::delete('/teams/destroy/{id}', [TeamController::class, 'destroy'])->name('teams.destroy');


Route::get('/players/create', [PlayerController::class, 'create'])->name('players.create');
Route::post('/players', [PlayerController::class, 'store'])->name('players.store');
Route::get('/players/index', [PlayerController::class, 'index'])->name('players.index');
Route::get('/players/edit/{id}', [PlayerController::class, 'edit'])->name('players.edit');
Route::get('/players/show/{id}', [PlayerController::class, 'show'])->name('players.show');
Route::put('/players/update/{id}', [PlayerController::class, 'update'])->name('players.update');
Route::delete('/players/destroy/{id}', [PlayerController::class, 'destroy'])->name('players.destroy');

Route::get('/games/create', [GameController::class, 'create'])->name('games.create');
Route::post('/games/store', [GameController::class, 'store'])->name('games.store');
Route::get('/games/index', [GameController::class, 'index'])->name('games.index');
Route::get('/games/edit/{id}', [GameController::class, 'edit'])->name('games.edit');
Route::put('/games/update/{id}', [GameController::class, 'update'])->name('games.update');
Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show');
Route::delete('/games/destroy/{id}', [GameController::class, 'destroy'])->name('games.destroy');
Route::put('/games/{game}/update-score', [GameController::class, 'updateScore'])->name('games.update-score');

Route::get('/goals/create', [GoalController::class, 'create'])->name('goals.create');
Route::post('/goals/store', [GoalController::class, 'store'])->name('goals.store');
Route::get('/goals/index', [GoalController::class, 'index'])->name('goals.index');
Route::get('/goals/edit/{id}', [GoalController::class, 'edit'])->name('goals.edit');
Route::put('/goals/update/{id}', [GoalController::class, 'update'])->name('goals.update');
Route::get('/goals/show/{id}', [GoalController::class, 'show'])->name('goals.show');
Route::delete('/goals/destroy/{id}', [GoalController::class, 'destroy'])->name('goals.destroy');
