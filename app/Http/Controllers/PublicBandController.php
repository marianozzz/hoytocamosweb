<?php

namespace App\Http\Controllers;

use App\Models\Band;
use App\Models\EntityType;
use App\Models\Genre;
use Illuminate\Http\Request;

class PublicBandController extends Controller
{
    /**
     * Listado público de bandas aprobadas.
     */
    public function index(Request $request)
    {
        $query = Band::with(['city', 'entityType', 'genres'])
            ->where('status', 'approved')
            ->orderBy('name');

        // Filtro por tipo de entidad
        if ($request->filled('entity_type')) {
            $query->where('entity_type_id', $request->entity_type);
        }

        // Filtro por género
        if ($request->filled('genre')) {
            $query->whereHas('genres', function ($q) use ($request) {
                $q->where('genres.id', $request->genre);
            });
        }

        // Búsqueda por nombre
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $bands = $query->paginate(12)->withQueryString();

        // Datos para los filtros
        $entityTypes = EntityType::orderBy('name')->get();
        $genres = Genre::orderBy('name')->get();

        return view('bands.index', compact('bands', 'entityTypes', 'genres'));
    }
    /**
 * Detalle público de una banda aprobada.
 */
public function show(string $slug)
{
    $band = Band::where('slug', $slug)
        ->where('status', 'approved')
        ->with([
            'user',
            'entityType',
            'country',
            'province',
            'city',
            'genres',
            'members',
            'socialLinks.socialPlatform',
            'media',
            'approvedReviews.user',
        ])
        ->firstOrFail();

    $averageRating = $band->averageRating();
    $reviewsCount = $band->reviewsCount();
    $userReview = auth()->check()
        ? $band->reviews()->where('user_id', auth()->id())->first()
        : null;

    return view('bands.show', compact('band', 'averageRating', 'reviewsCount', 'userReview'));
}
public function storeBand(Band $band)
{
    $user = auth()->user();

    if ($band->user_id === $user->id) {
        return back()->with('error', 'No puedes reseñar tu propia banda.');
    }

    if ($band->hasReviewedBy($user->id)) {
        return back()->with('error', 'Ya dejaste una reseña en esta banda.');
    }

    $validated = request()->validate([
        'rating' => ['nullable', 'integer', 'between:1,5'],
        'comment' => ['nullable', 'string', 'max:2000'],
    ]);

    if (empty($validated['rating']) && empty($validated['comment'])) {
        return back()->with('error', 'Debes dejar una calificación o un comentario.');
    }

    $band->reviews()->create([
        'user_id' => $user->id,
        'rating' => $validated['rating'] ?? null,
        'comment' => $validated['comment'] ?? null,
        'status' => 'approved',
    ]);

    return back()->with('status', '¡Gracias por tu reseña!');
}
}