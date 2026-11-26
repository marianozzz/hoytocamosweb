@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Dashboard</h1>
            <p class="text-muted mb-0">Resumen general de HoyTocamos.</p>
        </div>
        <span class="badge rounded-pill bg-dark">
            <i class="bi bi-calendar3 me-1"></i> {{ now()->format('d/m/Y') }}
        </span>
    </div>

    {{-- Fila 1: Small Boxes (tarjetas de colores) --}}
    <div class="row g-4 mb-4">
        {{-- Usuarios (Magenta) --}}
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm text-white h-100 overflow-hidden" style="background-color: var(--ht-magenta);">
                <div class="card-body position-relative p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="small mb-1 text-white-50">Usuarios</p>
                            <h2 class="fw-bold mb-0 display-5">{{ number_format($stats['users']) }}</h2>
                        </div>
                        <i class="bi bi-people-fill position-absolute bottom-0 end-0 opacity-25" style="font-size: 5rem; transform: translate(10px, 10px);"></i>
                    </div>
                    <a href="#" class="small text-white text-decoration-none mt-3 d-block">
                        Ver detalle <i class="bi bi-arrow-right-circle ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Bandas (Cian) --}}
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm text-dark h-100 overflow-hidden" style="background-color: var(--ht-cyan);">
                <div class="card-body position-relative p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="small mb-1 text-dark-50">Bandas / Artistas</p>
                            <h2 class="fw-bold mb-0 display-5">{{ number_format($stats['bands']) }}</h2>
                            @if ($stats['pending_bands'] > 0)
                                <span class="badge bg-dark text-white mt-1">{{ $stats['pending_bands'] }} pendientes</span>
                            @endif
                        </div>
                        <i class="bi bi-music-note-list position-absolute bottom-0 end-0 opacity-25" style="font-size: 5rem; transform: translate(10px, 10px);"></i>
                    </div>
                    <a href="{{ route('admin.bands.index') }}" class="small text-dark text-decoration-none mt-3 d-block">
                        Gestionar <i class="bi bi-arrow-right-circle ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Eventos (Amarillo) --}}
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm text-dark h-100 overflow-hidden" style="background-color: var(--ht-yellow);">
                <div class="card-body position-relative p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="small mb-1 text-dark-50">Eventos</p>
                            <h2 class="fw-bold mb-0 display-5">{{ number_format($stats['events']) }}</h2>
                        </div>
                        <i class="bi bi-calendar-event position-absolute bottom-0 end-0 opacity-25" style="font-size: 5rem; transform: translate(10px, 10px);"></i>
                    </div>
                    <a href="{{ route('admin.events.index') }}" class="small text-dark text-decoration-none mt-3 d-block">
                        Ver calendario <i class="bi bi-arrow-right-circle ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Posts (Oscuro) --}}
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm text-white h-100 overflow-hidden" style="background-color: var(--ht-dark);">
                <div class="card-body position-relative p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="small mb-1 text-white-50">Posts del blog</p>
                            <h2 class="fw-bold mb-0 display-5">{{ number_format($stats['posts']) }}</h2>
                        </div>
                        <i class="bi bi-journal-text position-absolute bottom-0 end-0 opacity-25" style="font-size: 5rem; transform: translate(10px, 10px);"></i>
                    </div>
                    <a href="{{ route('admin.posts.index') }}" class="small text-white text-decoration-none mt-3 d-block">
                        Leer blog <i class="bi bi-arrow-right-circle ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Fila 2: Info Boxes + Progreso --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 50px; height: 50px; background: rgba(230,0,126,.1);">
                        <i class="bi bi-geo-alt-fill fs-4" style="color: var(--ht-magenta);"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Lugares</p>
                        <h4 class="fw-bold mb-0">{{ number_format($stats['venues']) }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 50px; height: 50px; background: rgba(0,224,208,.12);">
                        <i class="bi bi-music-note-beamed fs-4" style="color: var(--ht-cyan);"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Géneros</p>
                        <h4 class="fw-bold mb-0">{{ number_format($stats['genres']) }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Bandas aprobadas</span>
                        <span class="fw-bold">
                            @if($stats['bands'] > 0)
                                {{ round((($stats['bands'] - $stats['pending_bands']) / $stats['bands']) * 100) }}%
                            @else
                                0%
                            @endif
                        </span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar" role="progressbar"
                             style="width: {{ $stats['bands'] > 0 ? (($stats['bands'] - $stats['pending_bands']) / $stats['bands']) * 100 : 0 }}%; background-color: var(--ht-magenta);"
                             aria-valuenow="..." aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="small text-muted mt-1">{{ $stats['pending_bands'] }} pendientes de revisión</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Accesos rápidos --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-lightning-charge me-2" style="color: var(--ht-magenta);"></i>
                        Accesos rápidos
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('admin.posts.create') }}" class="text-decoration-none">
                                <div class="border rounded-3 p-3 text-center h-100 transition-hover">
                                    <i class="bi bi-journal-plus fs-3 text-success"></i>
                                    <div class="small fw-semibold mt-2 text-dark">Nuevo post</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.events.create') }}" class="text-decoration-none">
                                <div class="border rounded-3 p-3 text-center h-100 transition-hover">
                                    <i class="bi bi-calendar-plus fs-3 text-warning"></i>
                                    <div class="small fw-semibold mt-2 text-dark">Nuevo evento</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.bands.create') }}" class="text-decoration-none">
                                <div class="border rounded-3 p-3 text-center h-100 transition-hover">
                                    <i class="bi bi-music-note-list fs-3 text-primary"></i>
                                    <div class="small fw-semibold mt-2 text-dark">Nueva banda</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-info-circle me-2" style="color: var(--ht-cyan);"></i>
                        Sistema
                    </h5>
                </div>
                <div class="card-body p-4">
                    <ul class="list-unstyled small mb-0">
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Laravel</span>
                            <span class="fw-semibold">{{ app()->version() }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">PHP</span>
                            <span class="fw-semibold">{{ phpversion() }}</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span class="text-muted">Entorno</span>
                            <span class="fw-semibold badge bg-success">{{ app()->environment() }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Listas inferiores --}}
    <div class="row g-4">
        {{-- Últimos posts --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid var(--ht-magenta) !important;">
                <div class="card-header bg-white border-0 pt-3 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-journal-text me-2" style="color: var(--ht-magenta);"></i>
                        Últimos posts
                    </h6>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Ver todos</a>
                </div>
                <div class="card-body p-0">
                    @if ($latestPosts->isEmpty())
                        <p class="text-muted small p-4 mb-0">Aún no hay posts.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($latestPosts as $post)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                                    <div class="text-truncate me-2">
                                        <div class="fw-semibold small text-truncate">{{ $post->title }}</div>
                                        <div class="text-muted small">{{ $post->user->name }} · {{ $post->created_at->format('d/m/Y') }}</div>
                                    </div>
                                    <a href="{{ route('admin.posts.show', $post) }}" class="btn btn-sm btn-light rounded-circle">
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        {{-- Próximos eventos --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid var(--ht-cyan) !important;">
                <div class="card-header bg-white border-0 pt-3 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-calendar-event me-2" style="color: var(--ht-cyan);"></i>
                        Próximos eventos
                    </h6>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Ver todos</a>
                </div>
                <div class="card-body p-0">
                    @if ($upcomingEvents->isEmpty())
                        <p class="text-muted small p-4 mb-0">No hay eventos próximos.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($upcomingEvents as $event)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                                    <div class="text-truncate me-2">
                                        <div class="fw-semibold small text-truncate">{{ $event->title }}</div>
                                        <div class="text-muted small">
                                            {{ $event->starts_at->format('d/m/Y H:i') }} · {{ $event->venue?->name ?? 'Sin lugar' }}
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.events.show', $event) }}" class="btn btn-sm btn-light rounded-circle">
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Últimas bandas --}}
    <div class="card border-0 shadow-sm mt-4" style="border-top: 4px solid var(--ht-yellow) !important;">
        <div class="card-header bg-white border-0 pt-3 px-4 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-music-note-list me-2" style="color: #b8a400;"></i>
                Últimas bandas / artistas
            </h6>
            <a href="{{ route('admin.bands.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Ver todas</a>
        </div>
        <div class="card-body p-4">
            @if ($latestBands->isEmpty())
                <p class="text-muted small mb-0">Aún no hay bandas.</p>
            @else
                <div class="row g-3">
                    @foreach ($latestBands as $band)
                        <div class="col-md-6 col-lg-4">
                            <div class="border rounded-3 p-3 h-100 d-flex align-items-center gap-3 transition-hover">
                                @if ($band->coverUrl())
                                    <img src="{{ $band->coverUrl() }}" alt="{{ $band->name }}"
                                         class="rounded-3" style="width: 48px; height: 48px; object-fit: cover;">
                                @else
                                    <div class="rounded-3 bg-light d-flex align-items-center justify-content-center"
                                         style="width: 48px; height: 48px;">
                                        <i class="bi bi-music-note text-muted"></i>
                                    </div>
                                @endif
                                <div class="text-truncate">
                                    <div class="fw-semibold small text-truncate">{{ $band->name }}</div>
                                    <div class="mt-1">
                                        @if ($band->status === 'approved')
                                            <span class="badge rounded-pill bg-success">Aprobada</span>
                                        @elseif ($band->status === 'rejected')
                                            <span class="badge rounded-pill bg-danger">Rechazada</span>
                                        @else
                                            <span class="badge rounded-pill bg-warning text-dark">Pendiente</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Pequeño CSS para el efecto hover --}}
    <style>
        .transition-hover {
            transition: all 0.2s ease;
        }
        .transition-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08) !important;
            border-color: var(--ht-magenta) !important;
        }
    </style>
@endsection