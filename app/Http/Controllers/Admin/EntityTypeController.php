<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EntityType;

class EntityTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $entityTypes = EntityType::withCount('bands')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.entity-type.index', compact('entityTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.entity-type.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:entity_types,name'],
        ]);

        // Generar slug único
        $validated['slug'] = EntityType::generateSlug($validated['name']);

        EntityType::create($validated);

        return redirect()
            ->route('admin.entity-types.index')
            ->with('status', 'Tipo de entidad creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EntityType $entityType)
    {
        $entityType->load(['bands' => function ($query) {
            $query->with(['country', 'province', 'city'])
                ->orderBy('name');
        }]);

        return view('admin.entity-type.show', compact('entityType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EntityType $entityType)
    {
        return view('admin.entity-type.edit', compact('entityType'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EntityType $entityType)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:entity_types,name,' . $entityType->id],
        ]);

        // Regenerar slug solo si el nombre cambió
        if ($validated['name'] !== $entityType->name) {
            $validated['slug'] = EntityType::generateSlug($validated['name'], $entityType->id);
        }

        $entityType->update($validated);

        return redirect()
            ->route('admin.entity-types.index')
            ->with('status', 'Tipo de entidad actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EntityType $entityType)
    {
        $entityType->delete();

        return redirect()
            ->route('admin.entity-types.index')
            ->with('status', 'Tipo de entidad eliminado correctamente.');
    }
}
