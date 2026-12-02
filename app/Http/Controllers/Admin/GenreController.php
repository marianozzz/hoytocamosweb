<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Genre;

class GenreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $genres = Genre::withCount('bands')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.genre.index', compact('genres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.genre.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:genres,name'],
        ]);

        // Generar slug único
        $validated['slug'] = Genre::generateSlug($validated['name']);

        Genre::create($validated);

        return redirect()
            ->route('admin.genres.index')
            ->with('status', 'Género creado correctamente.');
    }
        /**
     * Display the specified resource.
     */
    public function show(Genre $genre)
    {
        $genre->load(['bands', 'users']);

        return view('admin.genre.show', compact('genre'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Genre $genre)
    {
        return view('admin.genre.edit', compact('genre'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Genre $genre)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:genres,name,' . $genre->id],
        ]);

        // Regenerar slug solo si el nombre cambió
        if ($validated['name'] !== $genre->name) {
            $validated['slug'] = Genre::generateSlug($validated['name'], $genre->id);
        }

        $genre->update($validated);

        return redirect()
            ->route('admin.genres.index')
            ->with('status', 'Género actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Genre $genre)
    {
        $genre->delete();

        return redirect()
            ->route('admin.genres.index')
            ->with('status', 'Género eliminado correctamente.');
    }
}
