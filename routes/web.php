<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;


// DEFINIR A NOSSA PÁGINA PRINCIPAL
Route::get('/', [HomeController::class, 'index'])->name('home');

// ROTAS DE AUTENTICAÇÃO 
Route::controller(LoginController::class)->group(function () {
     Route::get('/login', 'showLoginForm')->name('login');
     Route::post('/login', 'authenticate');
});

// Rota para mostar a página de perfil do utilizador
Route::get('/profile', [ProfileController::class, 'show'])
     ->middleware('auth') // <-- SÓ UTILIZADORES AUTENTICADOS
     ->name('profile.show');

// Rota para MOSTRAR O FORMULÁRIO de edição perfil
Route::get('/profile/edit', [ProfileController::class, 'edit'])
     ->middleware('auth')
     ->name('profile.edit');

// Rota para GUARDAR as alterações perfil
Route::patch('/profile', [ProfileController::class, 'update'])
     ->middleware('auth')
     ->name('profile.update');

Route::controller(LogoutController::class)->group(function () {
     Route::get('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
     Route::get('/register', 'showRegistrationForm')->name('register');
     Route::post('/register', 'register');
});

// Rota para MOSTRAR O FORMULÁRIO de criação 
Route::get('/events/create', [EventController::class, 'create'])
     ->middleware('auth') // <-- SÓ UTILIZADORES AUTENTICADOS
     ->name('events.create');

// Rota para GUARDAR O NOVO EVENTO 
Route::post('/events', [EventController::class, 'store'])
     ->middleware('auth') // <-- SÓ UTILIZADORES AUTENTICADOS
     ->name('events.store');

Route::get('/events/{id}', [EventController::class, 'show'])
     ->name('events.show');

Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy')->middleware('auth');

// Rota para armazenar uma Pool
Route::post('/events/{id}/poll', [PollController::class, 'store'])
     ->middleware('auth')
     ->name('poll.store');

// Entrar num evento
Route::post('/events/{id}/join', [EventController::class, 'join'])
     ->middleware('auth')
     ->name('events.join');

// Sair de um evento
Route::delete('/events/{id}/leave', [EventController::class, 'leave'])
     ->middleware('auth')
     ->name('events.leave');

Route::get('/my-events', [EventController::class, 'myEvents'])
     ->middleware('auth')
     ->name('events.my');

Route::post('/events/{id}/comments', [EventController::class, 'storeComment'])->name('events.comments.store');

// Reportar evento
Route::post('/events/{id}/report', [ReportController::class, 'store'])
     ->middleware('auth')
     ->name('events.report');
     
// Rota para a pesquisa em tempo real
Route::get('/api/search', [SearchController::class, 'search'])->name('api.search');

// Mostrar formulário de edição de evento
Route::get('/events/{id}/edit', [EventController::class, 'edit'])
     ->middleware('auth')
     ->name('events.edit');

// Guardar as alterações
Route::put('/events/{id}', [EventController::class, 'update'])
     ->middleware('auth')
     ->name('events.update');

// Remover um participante
Route::delete('/events/{event}/attendee/{user}', [EventController::class, 'removeAttendee'])
     ->middleware('auth')
     ->name('events.attendee.remove');

// Gestão de Candidaturas
Route::controller(EventController::class)->middleware('auth')->group(function() {
    Route::patch('/events/{event}/attendee/{user}/accept', 'acceptRequest')->name('events.attendee.accept');
    Route::delete('/events/{event}/attendee/{user}/reject', 'rejectRequest')->name('events.attendee.reject');
});