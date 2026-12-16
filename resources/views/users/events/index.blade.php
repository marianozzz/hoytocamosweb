@extends('layouts.app')

@section('title', 'Mis eventos — HoyTocamos')

@section('content')
    <div class="container py-5">

        {{-- Cabecera --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h1 class="display-6 fw-bold mb-1">Mis eventos</h1>
                <p class="text-muted mb-0">Gestiona las fechas que publicaste en el calendario.</p>
            </div>
            <a href="{{ route('user.events.create') }}" class="btn btn-ht-primary">
                <i class="bi bi-plus-lg me-1"></i> Nuevo evento
            </a>
        </div>

        {{-- Mensajes --}}
        @if (session('status'))
            <div class="alert alert-success rounded-3" role="alert">
                <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger rounded-3" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Aviso sobre la aprobación --}}
        <div class="alert alert-light border rounded-3 small mb-4">
            <i class="bi bi-info-circle me-1" style="color: var(--ht-magenta);"></i>
            Los eventos nuevos quedan <strong>pendientes de revisión</strong> hasta que el equipo los apruebe.
            Mientras estén pendientes, no aparecerán en el calendario público.
        </div>

        {{-- Listado --}}
        @if ($events->isEmpty())
            <div class="ht-news text-center py-5">
                <i class="bi bi-calendar-x fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-0">Aún no tienes eventos publicados.</p>
                <p class="text-muted small">¡Crea tu primera fecha en el calendario!</p>
                <a href="{{ route('user.events.create') }}" class="btn btn-ht-primary btn-sm mt-3">
                    <i class="bi bi-plus-lg me-1"></i> Nuevo evento
                </a>
            </div>
        @else
            <div class="row g-4">
                @foreach ($events as $event)
                    <div class="col-md-6 col-lg-4">
                        <article class="ht-card h-100 d-flex flex-column">
                            {{-- Portada --}}
                            @if ($event->coverUrl())
                                <img src="{{ $event->coverUrl() }}" alt="{{ $event->title }}"
                                     class="card-img-top"
                                     style="height: 160px; object-fit: cover;">
                            @else
                                <div class="card-img-top d-flex align-items-center justify-content-center"
                                     style="height: 160px; background: linear-gradient(135deg, var(--ht-dark) 0%, var(--ht-dark-2) 100%);">
                                    <i class="bi bi-calendar-event" style="font-size: 3rem; color: var(--ht-magenta); opacity: .6;"></i>
                                </div>
                            @endif

                            <div class="card-body p-4 d-flex flex-column">
                                {{-- Estado --}}
                                <div class="mb-2">
                                    @if ($event->status === 'approved')
                                        <span class="badge rounded-pill bg-success">
                                            <i class="bi bi-check-circle me-1"></i> Aprobado
                                        </span>
                                    @elseif ($event->status === 'rejected')
                                        <span class="badge rounded-pill bg-danger">
                                            <i class="bi bi-x-circle me-1"></i> Rechazado
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-warning text-dark">
                                            <i class="bi bi-hourglass-split me-1"></i> Pendiente
                                        </span>
                                    @endif
                                </div>

                                {{-- Fecha --}}
                                <span class="ht-date-badge mb-2">
                                    {{ $event->starts_at->translatedFormat('l d M') }}
                                </span>

                                {{-- Título --}}
                                <h5 class="fw-bold mb-1">{{ $event->title }}</h5>

                                {{-- Tipo y lugar --}}
                                <p class="text-muted small mb-2">
                                    @if ($event->eventType)
                                        {{ $event->eventType->name }}
                                    @endif
                                    @if ($event->venue)
                                        · {{ $event->venue->name }}
                                    @endif
                                </p>

                                {{-- Descripción corta --}}
                                <p class="text-muted small mb-3">
                                    {{ $event->description ? \Illuminate\Support\Str::limit(strip_tags($event->description), 80) : 'Sin descripción.' }}
                                </p>

                                {{-- Acciones --}}
                                <div class="mt-auto d-flex gap-2">
                                    @if ($event->status === 'approved')
                                        <a href="{{ route('events.show', $event->slug) }}"
                                           class="btn btn-sm btn-outline-secondary rounded-pill flex-fill"
                                           title="Ver en el sitio público">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('user.events.edit', $event) }}"
                                       class="btn btn-sm btn-outline-primary rounded-pill flex-fill">
                                        <i class="bi bi-pencil me-1"></i> Editar
                                    </a>
                                    <form method="POST" action="{{ route('user.events.destroy', $event) }}"
                                          onsubmit="return confirm('¿Eliminar este evento? Esta acción no se puede deshacer.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            {{-- Paginación --}}
            <div class="mt-5 d-flex justify-content-center">
                {{ $events->links() }}
            </div>
        @endif

    </div>
@endsection