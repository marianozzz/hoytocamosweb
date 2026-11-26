<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicEventController extends Controller
{
    /**
     * Vista pública del calendario.
     */
    public function index()
    {
        return view('events.index');
    }

    /**
     * Feed JSON de eventos para FullCalendar.
     * FullCalendar envía 'start' y 'end' en cada navegación.
     */
    public function feed(Request $request): JsonResponse
    {
        $data = $request->validate([
            'start' => ['required', 'date'],
            'end' => ['required', 'date', 'after_or_equal:start'],
        ]);

        $events = Event::query()
            ->where('published', true)
            ->where('starts_at', '<', $data['end'])
            ->where(function ($query) use ($data) {
                $query->where('ends_at', '>=', $data['start'])
                      ->orWhereNull('ends_at');
            })
            ->with(['venue', 'city', 'eventType'])
            ->get()
            ->map(fn (Event $event) => [
                'id' => $event->id,
                'title' => $event->title,
                'start' => $event->starts_at->toIso8601String(),
                'end' => $event->ends_at?->toIso8601String(),
                'url' => route('events.show', $event->slug),
                'backgroundColor' => $event->eventType?->slug === 'recital' ? '#e6007e' : '#00e0d0',
                'borderColor' => 'transparent',
                'extendedProps' => [
                    'venue' => $event->venue?->name,
                    'city' => $event->city?->name,
                ],
            ]);

        return response()->json($events);
    }
    public function show(string $slug)
    {
        $event = Event::where('slug', $slug)
            ->where('published', true)
            ->with(['venue', 'city', 'eventType', 'user'])
            ->firstOrFail();

        // Cargar reseñas aprobadas con usuario
        $event->load(['approvedReviews.user']);

        $averageRating = $event->averageRating();
        $reviewsCount = $event->reviewsCount();
        $userReview = auth()->check()
            ? $event->reviews()->where('user_id', auth()->id())->first()
            : null;

        return view('events.show', compact('event', 'averageRating', 'reviewsCount', 'userReview'));
    }
}