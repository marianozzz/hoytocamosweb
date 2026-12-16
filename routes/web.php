<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\UserBandController;

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\VenueController;
use App\Http\Controllers\Admin\SocialPlatformController;
use App\Http\Controllers\Admin\BandController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\ProvinceController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\GenreController;
use App\Http\Controllers\Admin\EventTypeController;
use App\Http\Controllers\Admin\EntityTypeController;

use App\Http\Controllers\WallPostController;
use App\Http\Controllers\WallCommentController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\PublicUserController;
use App\Http\Controllers\PublicBandController;
use App\Http\Controllers\PublicPostController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\PublicVenueController;
use App\Http\Controllers\ReviewController;

use App\Http\Controllers\User\UserEventController;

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

    $upcomingEvents = \App\Models\Event::where('status', 'approved')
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

// Perfil público de usuario
Route::get('/usuarios/{user}', [PublicUserController::class, 'show'])->name('users.public.show');

// Muro de la comunidad
Route::get('/muro', [WallPostController::class, 'index'])->name('wall.index');

// Bandas públicas
Route::get('/bandas', [PublicBandController::class, 'index'])->name('bands.index');
Route::get('/bandas/{slug}', [PublicBandController::class, 'show'])->name('bands.show');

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

    // Muro: publicar
    Route::post('/muro', [WallPostController::class, 'store'])->name('wall.store');

    // Muro: comentarios
    Route::post('/muro/{wallPost}/comentarios', [WallCommentController::class, 'store'])->name('wall.comments.store');
    Route::delete('/muro/comentarios/{wallComment}', [WallCommentController::class, 'destroy'])->name('wall.comments.destroy');

    // Muro: editar / actualizar / eliminar posts
    Route::get('/muro/{wallPost}/editar', [WallPostController::class, 'edit'])->name('wall.edit');
    Route::put('/muro/{wallPost}', [WallPostController::class, 'update'])->name('wall.update');
    Route::delete('/muro/{wallPost}', [WallPostController::class, 'destroy'])->name('wall.destroy');

    // Muro: karma (votos)
    Route::post('/votos', [VoteController::class, 'store'])->name('votes.store');

    // Reportes
    Route::post('/reportes', [ReportController::class, 'store'])->name('reports.store');

    // Reseñas de eventos
    Route::post('/eventos/{event}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Reseñas de bandas
    Route::post('/bandas/{band}/reviews', [ReviewController::class, 'storeBand'])->name('reviews.band.store');

    // Seguidores
    Route::post('/usuarios/{user}/seguir', [FollowController::class, 'store'])->name('follows.store');
    Route::delete('/usuarios/{user}/seguir', [FollowController::class, 'destroy'])->name('follows.destroy');

    // Mis bandas (autogestión)
    Route::resource('/mis-bandas', UserBandController::class)
        ->parameters(['mis-bandas' => 'band'])
        ->names([
            'index' => 'user.bands.index',
            'create' => 'user.bands.create',
            'store' => 'user.bands.store',
            'show' => 'user.bands.show',
            'edit' => 'user.bands.edit',
            'update' => 'user.bands.update',
            'destroy' => 'user.bands.destroy',
        ]);

        // Mis eventos
Route::resource('/mis-eventos', UserEventController::class)
    ->parameters(['mis-eventos' => 'event'])
    ->names([
        'index' => 'user.events.index',
        'create' => 'user.events.create',
        'store' => 'user.events.store',
        'show' => 'user.events.show',
        'edit' => 'user.events.edit',
        'update' => 'user.events.update',
        'destroy' => 'user.events.destroy',
    ]);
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
    Route::patch('/events/{event}/approve', [EventController::class, 'approve'])->name('events.approve');
    Route::patch('/events/{event}/reject', [EventController::class, 'reject'])->name('events.reject');


    Route::resource('venues', VenueController::class);
    Route::resource('social-platforms', SocialPlatformController::class);

   
    Route::resource('bands', BandController::class);
    Route::patch('/bands/{band}/approve', [BandController::class, 'approve'])->name('bands.approve');
    Route::patch('/bands/{band}/reject', [BandController::class, 'reject'])->name('bands.reject');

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

    // Moderación de reportes
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::patch('/reports/{report}/review', [AdminReportController::class, 'review'])->name('reports.review');
    Route::patch('/reports/{report}/dismiss', [AdminReportController::class, 'dismiss'])->name('reports.dismiss');
    Route::patch('/reports/{report}/delete-content', [AdminReportController::class, 'deleteContent'])->name('reports.deleteContent');
    Route::patch('/reports/{report}/suspend-author', [AdminReportController::class, 'suspendAuthor'])->name('reports.suspendAuthor');
    Route::patch('/reports/{report}/suspend-reporter', [AdminReportController::class, 'suspendReporter'])->name('reports.suspendReporter');

    // Logout admin
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

require __DIR__.'/settings.php';