<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VerificationController as AdminVerificationController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\FollowerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImagenController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SavedPostController;
use App\Http\Controllers\TrendingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
Aquí es donde puede registrar rutas web para su aplicación. Estas
las rutas son cargadas por el RouteServiceProvider dentro de un grupo que
contiene el grupo de middleware "web".
*/

// Pagina Principal
Route::get('/', HomeController::class)->name('home');

// Explorar
Route::get('/explorar', ExploreController::class)->name('explore');

// Tendencias
Route::get('/tendencias', TrendingController::class)->name('trending');

// Buscador de usuarios
Route::get('/buscar', [UserController::class, 'search'])->name('users.search');

// Registro de Usuarios
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:register');

// Login de Usuario
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');
Route::post('/logout', [LogoutController::class, 'store'])->middleware('auth')->name('logout');

// Recuperar contraseña
Route::middleware('guest')->group(function () {
    Route::get('/recuperar-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/recuperar-password', [PasswordResetController::class, 'sendLink'])
        ->middleware('throttle:password-reset')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:password-reset')
        ->name('password.store');
});

// Rutas Perfil del Usuario Actual
Route::middleware('auth')->group(function () {
    // Cuenta y seguridad
    Route::get('/cuenta', [AccountController::class, 'index'])->name('account.index');
    Route::put('/cuenta/password', [AccountController::class, 'updatePassword'])->name('account.password.update');

    // Verificación de correo
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:verification')
        ->name('verification.send');

    Route::get('/editar-perfil', [PerfilController::class, 'index'])->name('perfil.index');
    Route::post('/editar-perfil', [PerfilController::class, 'store'])->name('perfil.store');

    // Publicaciones guardadas
    Route::get('/guardados', SavedPostController::class)->name('saved.index');

    // Notificaciones
    Route::get('/notificaciones', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notificaciones/leer-todas', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/notificaciones/{notification}', [NotificationController::class, 'read'])->name('notifications.read');

    // Acciones que requieren un correo verificado
    Route::middleware('verified')->group(function () {
        // Rutas para los Post del Usuario
        Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
        Route::post('/posts', [PostController::class, 'store'])->name('post.store');
        Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
        Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
        Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('post.destroy');

        // Rutas para seccion de Seguidores
        Route::post('/{user:username}/follow', [FollowerController::class, 'store'])->name('users.follow');
        Route::delete('/{user:username}/unfollow', [FollowerController::class, 'destroy'])->name('users.unfollow');

        // Rutas para seccion de comentarios en los post
        Route::post('/{user:username}/posts/{post}', [ComentarioController::class, 'store'])->name('comentario.store');

        // Rutas para Like a fotos
        Route::post('/posts/{post}/likes', [LikeController::class, 'store'])->name('posts.likes.store');
        Route::delete('/posts/{post}/likes', [LikeController::class, 'destroy'])->name('posts.likes.destroy');

        // Rutas para seccion de imagenes
        Route::post('/imagenes', [ImagenController::class, 'store'])
            ->middleware('throttle:uploads')
            ->name('imagenes.store');

        // Reportes de contenido
        Route::post('/reportes', [ReportController::class, 'store'])
            ->middleware('throttle:reports')
            ->name('reports.store');
    });
});

// Panel de administración
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::get('/reportes', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reportes/{report}', [AdminReportController::class, 'show'])->name('reports.show');
    Route::post('/reportes/{report}/descartar', [AdminReportController::class, 'dismiss'])->name('reports.dismiss');
    Route::post('/reportes/{report}/eliminar', [AdminReportController::class, 'destroyContent'])->name('reports.destroy-content');
    Route::post('/reportes/{report}/suspender', [AdminReportController::class, 'suspendAuthor'])->name('reports.suspend-author');

    Route::get('/usuarios', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/usuarios/{user}/suspender', [AdminUserController::class, 'suspend'])->name('users.suspend');
    Route::post('/usuarios/{user}/reactivar', [AdminUserController::class, 'unsuspend'])->name('users.unsuspend');

    Route::get('/verificaciones', [AdminVerificationController::class, 'index'])->name('verifications.index');
    Route::post('/verificaciones/{user}/verificar', [AdminVerificationController::class, 'verify'])->name('verifications.verify');
    Route::post('/verificaciones/{user}/reenviar', [AdminVerificationController::class, 'resend'])->name('verifications.resend');
});

// Rutas publicas del perfil, sus listas y sus posts
Route::get('/{user:username}/seguidores', [UserController::class, 'followers'])->name('users.followers');
Route::get('/{user:username}/siguiendo', [UserController::class, 'following'])->name('users.following');
Route::get('/{user:username}', [PostController::class, 'index'])->name('post.index');
Route::get('/{user:username}/posts/{post}', [PostController::class, 'show'])->name('posts.show');
