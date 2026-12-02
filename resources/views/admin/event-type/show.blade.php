@extends('layouts.admin')

@section('title', 'Ver tipo de evento — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Detalle del tipo de evento</h1>
            <p class="text-muted mb-0">Eventos que usan este tipo.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.event-types.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
            <a href="{{ route('admin.event-types.edit', $eventType) }}" class="btn btn-dark rounded-pill">
                <i class="bi bi-pencil me-1"></i> Editar
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- Columna principal --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-lg-5">

                    {{-- Cabecera --}}
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 64px; height: 64px; background: rgba(230,0,126,.1);">
                            <i class="bi bi-tag fs-2" style="color: var(--ht-magenta);"></i>
                        </div>
                        <div>
                            <h1 class="h3 fw-bold mb-1">{{ $eventType->name }}</h1>
                            <p class="text-muted small mb-0"><code>{{ $eventType->slug }}</code></p>
                        </div>
                    </div>

                    {{-- Eventos --}}
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-calendar-event me-1" style="color: var(--ht-cyan);"></i>
                        Eventos ({{ $eventType->events->count() }})
                    </h6>

                    @if ($eventType->events->isEmpty())
                        <p class="text-muted small mb-0">Ningún evento usa este tipo todavía.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Evento</th>
                                        <th>Fecha</th>
                                        <th>Lugar</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($eventType->events as $event)
                                        <tr>
                                            <td class="fw-semibold">
                                                <a href="{{ route('admin.events.show', $event) }}"
                                                   class="text-decoration-none text-dark">
                                                    {{ $event->title }}
                                                </a>
                                            </td>
                                            <td class="text-muted small">
                                                {{ $event->starts_at->format('d/m/Y H:i') }}
                                            </td>
                                            <td class="text-muted small">
                                                {{ $event->venue?->name ?? 'Sin lugar' }}
                                            </td>
                                            <td>
                                                @if ($event->published)
                                                    <span class="badge rounded-pill bg-success">Publicado</span>
                                                @else
                                                    <span class="badge rounded-pill bg-secondary">Borrador</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- Columna lateral --}}
        <div class="col-lg-4">
            {{-- Información --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-info-circle me-1" style="color: var(--ht-cyan);"></i>
                        Información
                    </h6>
                    <ul class="list-unstyled small mb-0">
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">ID</span>
                            <span class="fw-semibold">#{{ $eventType->id }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Slug</span>
                            <code>{{ $eventType->slug }}</code>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Eventos</span>
                            <span class="fw-semibold">{{ $eventType->events->count() }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Creado</span>
                            <span class="fw-semibold">{{ $eventType->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span class="text-muted">Actualizado</span>
                            <span class="fw-semibold">{{ $eventType->updated_at->format('d/m/Y H:i') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Acciones --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-gear me-1" style="color: #b8a400;"></i>
                        Acciones
                    </h6>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.event-types.edit', $eventType) }}" class="btn btn-dark rounded-pill">
                            <i class="bi bi-pencil me-1"></i> Editar tipo
                        </a>
                        <form method="POST" action="{{ route('admin.event-types.destroy', $eventType) }}"
                              onsubmit="return confirm('¿Eliminar este tipo de evento? Se quitará de los eventos que lo tengan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger rounded-pill w-100">
                                <i class="bi bi-trash me-1"></i> Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection