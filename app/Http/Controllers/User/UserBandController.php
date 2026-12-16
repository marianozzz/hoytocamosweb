<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Band;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class UserBandController extends Controller
{
    public function index()
    {
        $bands = Band::where('user_id', auth()->id())
            ->with(['entityType', 'city'])
            ->latest()
            ->paginate(10);

        return view('users.bands.index', compact('bands'));
    }

    public function create()
    {
        $entityTypes = \App\Models\EntityType::orderBy('name')->get();
        $genres = \App\Models\Genre::orderBy('name')->get();

        return view('users.bands.create', compact('entityTypes', 'genres'));
    }

            public function store(Request $request)
        {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'entity_type_id' => ['nullable', 'integer', 'exists:entity_types,id'],
                'bio' => ['nullable', 'string'],
                'founded_at' => ['nullable', 'date'],
                'country_id' => ['nullable', 'integer', 'exists:countries,id'],
                'province_id' => ['nullable', 'integer', 'exists:provinces,id'],
                'city_id' => ['nullable', 'integer', 'exists:cities,id'],
                'cover' => ['nullable', 'image', 'max:2048'],
                'gallery' => ['nullable', 'array'],
                'gallery.*' => ['image', 'max:2048'],
                'genres' => ['nullable', 'array'],
                'genres.*' => ['integer', 'exists:genres,id'],
            ]);

            // Generar slug único
            $validated['slug'] = Band::generateSlug($validated['name']);

            // Forzar autor y estado pendiente
            $validated['user_id'] = auth()->id();
            $validated['status'] = 'pending';

            // Guardar portada
            if ($request->hasFile('cover')) {
                $validated['cover'] = $request->file('cover')->store('bands/covers', 'public');
            }

            // Guardar galería
            if ($request->hasFile('gallery')) {
                $galleryPaths = [];
                foreach ($request->file('gallery') as $image) {
                    $galleryPaths[] = $image->store('bands/gallery', 'public');
                }
                $validated['gallery'] = $galleryPaths;
            }

            // Crear banda
            $band = Band::create($validated);

            // Sincronizar géneros
            $band->genres()->sync($validated['genres'] ?? []);

            // Crear redes sociales pendientes (desde la sesión, si las hubiera)
            $pendingLinks = session()->pull('pending_social_links', []);
            foreach ($pendingLinks as $link) {
                $band->socialLinks()->create($link);
            }

            // Crear demos pendientes (desde la sesión, si las hubiera)
            $pendingMedia = session()->pull('pending_media', []);
            foreach ($pendingMedia as $media) {
                $band->media()->create($media);
            }

            return redirect()
                ->route('user.bands.index')
                ->with('status', 'Banda enviada para revisión. Te avisaremos cuando sea aprobada.');
        }

        public function edit(Band $band)
    {
        if ((int) $band->user_id !== (int) auth()->id()) {
            abort(403);
        }

        $band->load(['genres', 'country', 'province', 'city']);

        $entityTypes = \App\Models\EntityType::orderBy('name')->get();
        $genres = \App\Models\Genre::orderBy('name')->get();

        return view('users.bands.edit', compact('band', 'entityTypes', 'genres'));
    }

    public function update(Request $request, Band $band)
    {
        // Solo el dueño puede editar (cast a int para evitar string vs int)
        if ((int) $band->user_id !== (int) auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'entity_type_id' => ['nullable', 'integer', 'exists:entity_types,id'],
            'bio' => ['nullable', 'string'],
            'founded_at' => ['nullable', 'date'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'province_id' => ['nullable', 'integer', 'exists:provinces,id'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'cover' => ['nullable', 'image', 'max:2048'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'max:2048'],
            'genres' => ['nullable', 'array'],
            'genres.*' => ['integer', 'exists:genres,id'],
        ]);

        // Regenerar slug solo si el nombre cambió
        if ($validated['name'] !== $band->name) {
            $validated['slug'] = Band::generateSlug($validated['name'], $band->id);
        }

        // Al editar, vuelve a pending para re-revisión
        $validated['status'] = 'pending';
        $validated['approved_at'] = null;
        $validated['approved_by'] = null;

        // Reemplazar portada si se subió una nueva
        if ($request->hasFile('cover')) {
            if ($band->cover) {
                Storage::disk('public')->delete($band->cover);
            }
            $validated['cover'] = $request->file('cover')->store('bands/covers', 'public');
        }

        // Añadir nuevas imágenes a la galería existente
        if ($request->hasFile('gallery')) {
            $currentGallery = $band->gallery ?? [];
            foreach ($request->file('gallery') as $image) {
                $currentGallery[] = $image->store('bands/gallery', 'public');
            }
            $validated['gallery'] = $currentGallery;
        }

        $band->update($validated);

        // Sincronizar géneros
        $band->genres()->sync($validated['genres'] ?? []);

        return redirect()
            ->route('user.bands.index')
            ->with('status', 'Banda actualizada. Volverá a revisión antes de mostrarse públicamente.');
    }
}