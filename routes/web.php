<?php

use Illuminate\Support\Facades\Route;

// 1. IMPORTAR OS NOSSOS CONTROLADORES
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;


// 2. DEFINIR A NOSSA PÁGINA PRINCIPAL (HOME)
Route::get('/', [HomeController::class, 'index'])->name('home');

// 3. MANTER AS ROTAS DE AUTENTICAÇÃO (Estão perfeitas)
// Estas rotas correspondem aos métodos que adaptámos nos nossos Controllers.
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate'); // Corresponde ao nosso método authenticate()
});

Route::controller(LogoutController::class)->group(function () {
    Route::get('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register'); // Corresponde ao nosso método register()
});

// Rota para MOSTRAR O FORMULÁRIO de criação (GET)
// IMPORTANTE: Tem de vir ANTES de '/events/{id}'
Route::get('/events/create', [EventController::class, 'create'])
     ->middleware('auth') // <-- SÓ UTILIZADORES AUTENTICADOS
     ->name('events.create');

// Rota para GUARDAR O NOVO EVENTO (POST)
Route::post('/events', [EventController::class, 'store'])
     ->middleware('auth') // <-- SÓ UTILIZADORES AUTENTICADOS
     ->name('events.store');

Route::get('/events/{id}', [EventController::class, 'show'])
     ->name('events.show'); // Damos-lhe o nome 'events.show'

