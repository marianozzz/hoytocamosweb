<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Band;
use App\Models\City;
use App\Models\Event;
use App\Models\Genre;
use App\Models\Post;
use App\Models\User;
use App\Models\Venue;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'genres' => Genre::count(),
            'cities' => City::count(),
            'posts' => Post::count(),
            'events' => Event::count(),
            'venues' => Venue::count(),
            'bands' => Band::count(),
            'pending_bands' => Band::where('status', 'pending')->count(),
            'pending_events' => Event::where('status', 'pending')->count(),
        ];

        // Últimos posts publicados
        $latestPosts = Post::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Próximos eventos (solo aprobados)
        $upcomingEvents = Event::with(['venue', 'city'])
            ->where('status', 'approved')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->take(5)
            ->get();

        // Últimas bandas
        $latestBands = Band::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats',
            'latestPosts',
            'upcomingEvents',
            'latestBands'
        ));
    }
}