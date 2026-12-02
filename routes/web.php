<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\VenueController;
use App\Http\Controllers\Admin\SocialPlatformController;
use App\Http\Controllers\Admin\BandController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\PublicPostController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PublicVenueController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\ProvinceController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\GenreController;
use App\Http\Controllers\Admin\EventTypeController;
use App\Http\Controllers\Admin\EntityTypeController;

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/

// Portada
Route::get('/', function () {
    $posts = \App\Models\Post::where('published', true)
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->latest('published_at')
        ->take(2)
        ->get();

    $upcomingEvents = \App\Models\Event::where('published', true)
        ->where('starts_at', '>=', now())
        ->with(['venue', 'city', 'eventType'])
        ->orderBy('starts_at')
        ->take(3)
        ->get();

        $featuredVenues = \App\Models\Venue::with('city')
    ->orderBy('name')
    ->take(3)
    ->get();

    return view('welcome', compact('posts', 'upcomingEvents', 'featuredVenues'));

})->name('home');

// Blog público
Route::get('/noticias', [PublicPostController::class, 'index'])->name('posts.index');
Route::get('/noticias/{slug}', [PublicPostController::class, 'show'])->name('posts.show');

// Calendario público
Route::get('/eventos', [PublicEventController::class, 'index'])->name('events.index');
Route::get('/eventos/feed', [PublicEventController::class, 'feed'])->name('events.feed');
Route::get('/eventos/{slug}', [PublicEventController::class, 'show'])->name('events.show');

// Lugares públicos

Route::get('/lugares', [PublicVenueController::class, 'index'])->name('venues.index');
Route::get('/lugares/{slug}', [PublicVenueController::class, 'show'])->name('venues.show');

/*
|--------------------------------------------------------------------------
| Rutas de usuario autenticado
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'not_suspended'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Mi perfil
    Route::get('/perfil', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/perfil/editar', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');

    Route::resource('users', UserController::class);

    // Reseñas (solo usuarios registrados)
    Route::post('/eventos/{event}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

/*
|--------------------------------------------------------------------------
| Login del panel de administración (público)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.attempt');
});

/*
|--------------------------------------------------------------------------
| Panel de administración (protegido por admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // CRUDs
    Route::resource('posts', PostController::class);
    Route::resource('events', EventController::class);
    Route::resource('venues', VenueController::class);
    Route::resource('social-platforms', SocialPlatformController::class);
    Route::resource('bands', BandController::class);
    Route::resource('users', AdminUserController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('genres', GenreController::class);
    Route::resource('event-types', EventTypeController::class);
    Route::resource('entity-types', EntityTypeController::class);

        // Ubicaciones
    Route::resource('countries', CountryController::class);
    Route::resource('provinces', ProvinceController::class);
    Route::resource('cities', CityController::class);

    // Suspender / reactivar usuarios
    Route::patch('/users/{user}/suspend', [AdminUserController::class, 'suspend'])->name('users.suspend');
    Route::patch('/users/{user}/reinstate', [AdminUserController::class, 'reinstate'])->name('users.reinstate');

    // Logout admin
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

require __DIR__.'/settings.php';