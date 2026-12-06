<?php

use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\FollowerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImagenController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisterController;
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

// Rutas Perfil del Usuario Actual
Route::middleware('auth')->group(function () {
    Route::get('/editar-perfil', [PerfilController::class, 'index'])->name('perfil.index');
    Route::post('/editar-perfil', [PerfilController::class, 'store'])->name('perfil.store');

    // Rutas para los Post del Usuario
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('post.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('post.destroy');

    // Publicaciones guardadas
    Route::get('/guardados', SavedPostController::class)->name('saved.index');

    // Notificaciones
    Route::get('/notificaciones', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notificaciones/leer-todas', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/notificaciones/{notification}', [NotificationController::class, 'read'])->name('notifications.read');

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
});

// Rutas publicas del perfil, sus listas y sus posts
Route::get('/{user:username}/seguidores', [UserController::class, 'followers'])->name('users.followers');
Route::get('/{user:username}/siguiendo', [UserController::class, 'following'])->name('users.following');
Route::get('/{user:username}', [PostController::class, 'index'])->name('post.index');
Route::get('/{user:username}/posts/{post}', [PostController::class, 'show'])->name('posts.show');
