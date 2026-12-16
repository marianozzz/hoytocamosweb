<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Event;
use App\Models\EventType;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Listado de eventos con filtro por estado.
     */
    public function index(Request $request)
    {
        $query = Event::with(['user', 'eventType', 'venue', 'city'])
            ->latest('starts_at');

        $status = $request->get('status', 'all');
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $events = $query->paginate(10)->withQueryString();

        $pendingCount = Event::where('status', 'pending')->count();
        $approvedCount = Event::where('status', 'approved')->count();
        $rejectedCount = Event::where('status', 'rejected')->count();

        return view('admin.event.index', compact(
            'events',
            'status',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    /**
     * Formulario de creación.
     */
    public function create()
    {
        $eventTypes = EventType::orderBy('name')->get();

        return view('admin.event.create', compact('eventTypes'));
    }

    /**
     * Guardar nuevo evento.
     */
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
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $validated['slug'] = Event::generateSlug($validated['title']);
        $validated['user_id'] = auth()->id();

        if ($validated['status'] === 'approved') {
            $validated['approved_at'] = now();
            $validated['approved_by'] = auth()->id();
        }

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('events/covers', 'public');
        }

        Event::create($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'Evento creado correctamente.');
    }

    /**
     * Detalle de un evento.
     */
    public function show(Event $event)
    {
        $event->load(['user', 'approvedBy', 'eventType', 'venue.city', 'city']);

        return view('admin.event.show', compact('event'));
    }

    /**
     * Formulario de edición.
     */
    public function edit(Event $event)
    {
        $eventTypes = EventType::orderBy('name')->get();

        return view('admin.event.edit', compact('event', 'eventTypes'));
    }

    /**
     * Actualizar evento.
     */
    public function update(Request $request, Event $event)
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
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        if ($validated['title'] !== $event->title) {
            $validated['slug'] = Event::generateSlug($validated['title'], $event->id);
        }

        // Gestionar aprobación según el nuevo estado
        if ($validated['status'] === 'approved' && $event->status !== 'approved') {
            $validated['approved_at'] = now();
            $validated['approved_by'] = auth()->id();
        } elseif ($validated['status'] !== 'approved') {
            $validated['approved_at'] = null;
            $validated['approved_by'] = null;
        }

        if ($request->hasFile('cover')) {
            if ($event->cover) {
                Storage::disk('public')->delete($event->cover);
            }
            $validated['cover'] = $request->file('cover')->store('events/covers', 'public');
        }

        $event->update($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'Evento actualizado correctamente.');
    }

    /**
     * Eliminar evento.
     */
    public function destroy(Event $event)
    {
        if ($event->cover) {
            Storage::disk('public')->delete($event->cover);
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'Evento eliminado correctamente.');
    }

    /**
     * Aprobar un evento pendiente (acción rápida desde el listado).
     */
    public function approve(Event $event)
    {
        if ($event->status === 'approved') {
            return back()->with('error', 'Este evento ya está aprobado.');
        }

        $event->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        return back()->with('status', "Evento \"{$event->title}\" aprobado correctamente.");
    }

    /**
     * Rechazar un evento pendiente (acción rápida desde el listado).
     */
    public function reject(Event $event)
    {
        if ($event->status === 'rejected') {
            return back()->with('error', 'Este evento ya está rechazado.');
        }

        $event->update([
            'status' => 'rejected',
            'approved_at' => null,
            'approved_by' => auth()->id(),
        ]);

        return back()->with('status', "Evento \"{$event->title}\" rechazado.");
    }
}