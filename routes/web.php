<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StaticPageController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FAQController;
use App\Http\Controllers\EventMessageController;
use App\Http\Controllers\ChatController;

/*
|--------------------
| Web Routes
|--------------------
*/

// --- PÁGINA PRINCIPAL E PESQUISA ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/api/search', [EventController::class, 'searchApi'])->name('api.search');

// --- PÁGINAS ESTÁTICAS ---
Route::get('/about', [StaticPageController::class, 'about'])->name('about');
Route::get('/features', [StaticPageController::class, 'features'])->name('features');

// --- AUTENTICAÇÃO ---
Route::middleware('guest')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'authenticate');
    });
    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'showRegistrationForm')->name('register');
        Route::post('/register', 'register');
    });
});

// Logout 
Route::post('/logout', [LogoutController::class, 'logout'])->middleware('auth')->name('logout');


// --- xUSER ---
Route::middleware('auth')->group(function () {

    // 1. PERFIL
    Route::controller(ProfileController::class)->prefix('profile')->group(function () {
        Route::get('/', 'show')->name('profile.show');
        Route::get('/edit', 'edit')->name('profile.edit');
        Route::patch('/', 'update')->name('profile.update');
        Route::get('/delete-account', 'deleteAccountPage')->name('profile.delete_account');
        Route::delete('/', 'destroy')->name('profile.destroy');
    });

    // 2. NOTIFICAÇÕES
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

    Route::middleware(['auth'])->group(function () {
        Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');

        Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.readAll');
    });


    // 3. GESTÃO/PARTICIPAÇÃO DE EVENTOS
    Route::controller(EventController::class)->group(function () {
        // Eventos
        Route::get('/my-events', 'myEvents')->name('events.my');

        // Criar Evento
        Route::get('/events/create', 'create')->name('events.create');
        Route::post('/events', 'store')->name('events.store');

        // Editar/Apagar Evento
        Route::get('/events/{id}/edit', 'edit')->name('events.edit');
        Route::put('/events/{id}', 'update')->name('events.update');
        Route::delete('/events/{id}', 'destroy')->name('events.destroy');

        // JOIN LEAVE
        Route::post('/events/{id}/join', 'join')->name('events.join');
        Route::delete('/events/{id}/leave', 'leave')->name('events.leave');

        Route::post('/events/{id}/add-user', [EventController::class, 'addUser'])->name('events.addUser');
        Route::post('/events/{id}/invite', [EventController::class, 'inviteUser'])->name('events.invite');

        Route::patch('/events/{id}/cancel', 'cancel')->name('events.cancel');
    });

    Route::controller(App\Http\Controllers\TicketController::class)->group(function () {
        // Página de Checkout
        Route::get('/events/{id}/checkout', 'showCheckout')->name('events.checkout');

        // Processar Pagamento
        Route::post('/events/{id}/purchase', 'purchase')->name('events.purchase');
    });

    // Votações 
    Route::post('/events/{id}/poll', [PollController::class, 'store'])->name('poll.store');

    // Reportar
    Route::post('/events/{id}/report', [ReportController::class, 'store'])->name('events.report');
    Route::post('/comments/{comment}/report', [ReportController::class, 'storeComment'])->name('comments.report');

    // Comentários
    Route::controller(CommentController::class)->group(function () {
        Route::post('/events/{event}/comments', 'store')->name('events.comments.store');
        Route::put('/events/{event}/comments/{comment}', 'update')->name('events.comments.update');
        Route::delete('/events/{event}/comments/{comment}', 'destroy')->name('events.comments.destroy');
        Route::post('/comments/{comment}/vote', 'vote')->name('comments.vote');
    });

    // Rota para ver a página de chat
    Route::get('/events/{id}/chat', [ChatController::class, 'show'])->name('events.chat');

    // Rota para enviar mensagem
    Route::post('/events/{id}/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
});

// --- ADMIN---
Route::prefix('admin')->middleware('auth')->controller(AdminController::class)->group(function () {
    // Dashboard
    Route::get('/users', 'index')->name('admin.users');

    // Gestão de Users
    Route::get('/users/create', 'create')->name('admin.users.create');
    Route::post('/users', 'store')->name('admin.users.store');
    Route::patch('/users/{user}/block', 'toggleBlock')->name('admin.users.block');
    Route::delete('/users/{user}', 'destroy')->name('admin.users.delete');
    Route::get('/users/{user}/edit', 'edit')->name('admin.users.edit');
    Route::patch('/users/{user}', 'update')->name('admin.users.update');

    // Atualizar status do report via modal
    Route::patch('/reports/{report}/status', 'updateReportStatus')->name('admin.reports.status');

    // Adicionar Categorias
    Route::post('/categories', 'storeCategory')->name('admin.categories.store');
    Route::delete('/categories/{category}', 'destroyCategory')->name('admin.categories.delete');
});

// Rota para eliminar comentários via Admin
Route::delete('/admin/comments/{id}', [CommentController::class, 'destroyAdmin'])
    ->middleware('auth')
    ->name('admin.comments.delete');

// Guardar as alterações
Route::put('/events/{id}', [EventController::class, 'update'])
    ->middleware('auth')
    ->name('events.update');

// Remover um participante
Route::delete('/events/{event}/attendee/{user}', [EventController::class, 'removeAttendee'])
    ->middleware('auth')
    ->name('events.attendee.remove');

// Gestão de Candidaturas
Route::controller(EventController::class)->middleware('auth')->group(function () {
    Route::patch('/events/{event}/attendee/{user}/accept', 'acceptRequest')->name('events.attendee.accept');
    Route::delete('/events/{event}/attendee/{user}/reject', 'rejectRequest')->name('events.attendee.reject');
});

// Aceitar ou Recusar Convites
Route::post('/invites/{invite}/accept', [InvitationController::class, 'accept'])->name('invites.accept');
Route::delete('/invites/{invite}/decline', [InvitationController::class, 'decline'])->name('invites.decline');

Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
Route::get('/events', [EventController::class, 'index'])->name('events.index');

Route::get('/users/{id}', [ProfileController::class, 'showPublic'])->name('users.show');

// Votar ou Apagar Votações
Route::post('/polls/{poll}/vote', [PollController::class, 'vote'])->name('poll.vote')->middleware('auth');
Route::delete('/polls/{poll}', [PollController::class, 'destroy'])->name('poll.destroy');
Route::patch('/polls/{poll}/close', [PollController::class, 'close'])->name('poll.close');

// Recuperar Password
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->middleware('guest')->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('guest')->name('password.email');

Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->middleware('guest')->name('password.reset');
Route::post('/reset-password', [NewPasswordController::class, 'store'])->middleware('guest')->name('password.update');

// Upload Event Files
Route::get('/events/{event}/files', [FileController::class, 'index'])->name('events.files');
Route::post('/events/{event}/files', [FileController::class, 'store'])->name('events.files.store');

// Página de FAQ
Route::get('/faq', [FAQController::class, 'index'])->name('faq');

// Mensagens fixadas
Route::post('/events/{id}/message', [EventMessageController::class, 'store'])->name('events.message.store')->middleware('auth');
Route::delete('/events/message/{id}', [EventMessageController::class, 'destroy'])->name('events.message.destroy')->middleware('auth');

// Login Google
Route::get('auth/google', [App\Http\Controllers\Auth\GoogleController::class, 'redirect'])->name('google.login');
Route::get('auth/google/call-back', [App\Http\Controllers\Auth\GoogleController::class, 'callbackGoogle']);