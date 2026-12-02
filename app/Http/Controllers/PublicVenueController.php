<?php

namespace App\Http\Controllers;

use App\Models\Venue;

class PublicVenueController extends Controller
{
    public function index()
    {
        $venues = Venue::with('city')
            ->orderBy('name')
            ->paginate(12);

        return view('venues.index', compact('venues'));
    }
        public function show(string $slug)
    {
        $venue = Venue::where('slug', $slug)
            ->with(['city', 'socialLinks.socialPlatform'])
            ->firstOrFail();

        return view('venues.show', compact('venue'));
    }
}