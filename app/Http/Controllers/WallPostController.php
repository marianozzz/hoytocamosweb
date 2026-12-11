<?php

namespace App\Http\Controllers;

use App\Models\WallPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WallPostController extends Controller
{
    /**
     * Listado público del muro.
     */
    public function index()
    {
        $viewer = auth()->user();

        $query = WallPost::with([
                'user',
                'comments.user',
                'comments.replies.user',
            ])
            ->latest();

        if (!$viewer) {
            // Invitados: solo posts públicos
            $query->where('visibility', 'public');
        } else {
            // Usuarios logueados: públicos + posts de sus seguidores + sus propios privados
            $query->where(function ($q) use ($viewer) {
                $q->where('visibility', 'public');

                // Posts de "seguidores" de autores a los que sigo
                $followingIds = $viewer->following()->pluck('users.id');
                if ($followingIds->isNotEmpty()) {
                    $q->orWhere(function ($sub) use ($followingIds) {
                        $sub->where('visibility', 'followers')
                            ->whereIn('user_id', $followingIds);
                    });
                }

                // Mis propios posts privados
                $q->orWhere(function ($sub) use ($viewer) {
                    $sub->where('visibility', 'private')
                        ->where('user_id', $viewer->id);
                });
            });
        }

        $posts = $query->paginate(15);

        return view('wall.index', compact('posts'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('wall.create');
    }

        /**
         * Store a newly created resource in storage.
         */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'max:2048'],
            'visibility' => ['nullable', 'in:public,followers,private'],
        ]);

        $validated['user_id'] = auth()->id();
        $validated['visibility'] = $validated['visibility'] ?? 'public';

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('wall/images', 'public');
        }

        WallPost::create($validated);

        return redirect()
            ->route('wall.index')
            ->with('status', 'Publicación creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

        /**
         * Show the form for editing the specified resource.
         */
    public function edit(WallPost $wallPost)
    {
        // Solo el autor puede editar su post
        if ($wallPost->user_id !== auth()->id()) {
            abort(403);
        }

        return view('wall.edit', compact('wallPost'));
    }

    public function update(Request $request, WallPost $wallPost)
    {
        // Solo el autor puede editar su post
        if ($wallPost->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'max:2048'],
            'visibility' => ['required', 'in:public,followers,private'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        // Eliminar imagen actual si se marcó el checkbox
        if (!empty($validated['remove_image']) && $wallPost->image) {
            Storage::disk('public')->delete($wallPost->image);
            $validated['image'] = null;
        }

        // Reemplazar imagen si se subió una nueva
        if ($request->hasFile('image')) {
            // Borrar la imagen anterior si existía
            if ($wallPost->image) {
                Storage::disk('public')->delete($wallPost->image);
            }

            $validated['image'] = $request->file('image')->store('wall/images', 'public');
        }

        $wallPost->update([
            'body' => $validated['body'],
            'image' => $validated['image'] ?? $wallPost->image,
            'visibility' => $validated['visibility'],
        ]);

        return redirect()
            ->route('wall.index')
            ->with('status', 'Publicación actualizada correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WallPost $wallPost)
    {
        // Solo el autor o un admin pueden eliminar
        if ($wallPost->user_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403);
        }

        // Borrar la imagen del storage si existe
        if ($wallPost->image) {
            Storage::disk('public')->delete($wallPost->image);
        }

        $wallPost->delete();

        return redirect()
            ->route('wall.index')
            ->with('status', 'Publicación eliminada correctamente.');
    }
}