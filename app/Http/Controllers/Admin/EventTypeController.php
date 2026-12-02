<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventType;

class EventTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $eventTypes = EventType::withCount('events')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.event-type.index', compact('eventTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.event-type.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:event_types,name'],
        ]);

        // Generar slug único
        $validated['slug'] = EventType::generateSlug($validated['name']);

        EventType::create($validated);

        return redirect()
            ->route('admin.event-types.index')
            ->with('status', 'Tipo de evento creado correctamente.');
    }
    /**
     * Display the specified resource.
     */
    public function show(EventType $eventType)
    {
        $eventType->load(['events' => function ($query) {
            $query->with(['venue', 'city'])
                ->orderBy('starts_at', 'desc');
        }]);

        return view('admin.event-type.show', compact('eventType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EventType $eventType)
    {
        return view('admin.event-type.edit', compact('eventType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EventType $eventType)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:event_types,name,' . $eventType->id],
        ]);

        // Regenerar slug solo si el nombre cambió
        if ($validated['name'] !== $eventType->name) {
            $validated['slug'] = EventType::generateSlug($validated['name'], $eventType->id);
        }

        $eventType->update($validated);

        return redirect()
            ->route('admin.event-types.index')
            ->with('status', 'Tipo de evento actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EventType $eventType)
    {
        $eventType->delete();

        return redirect()
            ->route('admin.event-types.index')
            ->with('status', 'Tipo de evento eliminado correctamente.');
    }
}
