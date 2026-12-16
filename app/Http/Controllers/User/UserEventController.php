<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserEventController extends Controller
{
    public function index()
    {
        $events = Event::where('user_id', auth()->id())
            ->with(['eventType', 'venue', 'city'])
            ->latest('starts_at')
            ->paginate(10);

        return view('users.events.index', compact('events'));
    }

    public function create()
    {
        $eventTypes = \App\Models\EventType::orderBy('name')->get();

        return view('users.events.create', compact('eventTypes'));
    }
        public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'event_type_id' => ['nullable', 'integer', 'exists:event_types,id'],
            'venue_id' => ['nullable', 'integer', 'exists:venues,id'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'address' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'cover' => ['nullable', 'image', 'max:2048'],
        ]);

        // Generar slug único
        $validated['slug'] = Event::generateSlug($validated['title']);

        // Forzar autor y estado pendiente
        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        // Guardar portada
        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('events/covers', 'public');
        }

        Event::create($validated);

        return redirect()
            ->route('user.events.index')
            ->with('status', 'Evento enviado para revisión. Te avisaremos cuando sea aprobado.');
    }
    public function edit(Event $event)
    {
        // Solo el dueño puede editar (cast a int para evitar string vs int)
        if ((int) $event->user_id !== (int) auth()->id()) {
            abort(403);
        }

        $eventTypes = \App\Models\EventType::orderBy('name')->get();

        return view('users.events.edit', compact('event', 'eventTypes'));
    }
    public function update(Request $request, Event $event)
    {
        // Solo el dueño puede editar
        if ((int) $event->user_id !== (int) auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'event_type_id' => ['nullable', 'integer', 'exists:event_types,id'],
            'venue_id' => ['nullable', 'integer', 'exists:venues,id'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'address' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'cover' => ['nullable', 'image', 'max:2048'],
        ]);

        // Regenerar slug solo si el título cambió
        if ($validated['title'] !== $event->title) {
            $validated['slug'] = Event::generateSlug($validated['title'], $event->id);
        }

        // Al editar, vuelve a pending para re-revisión
        $validated['status'] = 'pending';
        $validated['approved_at'] = null;
        $validated['approved_by'] = null;

        // Reemplazar portada si se subió una nueva
        if ($request->hasFile('cover')) {
            if ($event->cover) {
                Storage::disk('public')->delete($event->cover);
            }
            $validated['cover'] = $request->file('cover')->store('events/covers', 'public');
        }

        $event->update($validated);

        return redirect()
            ->route('user.events.index')
            ->with('status', 'Evento actualizado. Volverá a revisión antes de mostrarse públicamente.');
    }
    public function destroy(Event $event)
    {
        // Solo el dueño puede eliminar (cast a int para evitar string vs int)
        if ((int) $event->user_id !== (int) auth()->id()) {
            abort(403);
        }

        // Borrar portada del storage si existe
        if ($event->cover) {
            Storage::disk('public')->delete($event->cover);
        }

        $event->delete();

        return redirect()
            ->route('user.events.index')
            ->with('status', 'Evento eliminado correctamente.');
    }
}