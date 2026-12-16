@extends('layouts.app')

@section('title', 'Mis bandas — HoyTocamos')

@section('content')
    <div class="container py-5">

        {{-- Cabecera --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h1 class="display-6 fw-bold mb-1">Mis bandas</h1>
                <p class="text-muted mb-0">Gestiona tus proyectos musicales y artísticos.</p>
            </div>
            <a href="{{ route('user.bands.create') }}" class="btn btn-ht-primary">
                <i class="bi bi-plus-lg me-1"></i> Nueva banda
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
            Las bandas nuevas quedan <strong>pendientes de revisión</strong> hasta que el equipo las apruebe.
            Mientras estén pendientes, no aparecerán en la sección pública de bandas.
        </div>

        {{-- Listado --}}
        @if ($bands->isEmpty())
            <div class="ht-news text-center py-5">
                <i class="bi bi-music-note-list fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-0">Aún no tienes bandas creadas.</p>
                <p class="text-muted small">¡Crea tu primera banda o proyecto artístico!</p>
                <a href="{{ route('user.bands.create') }}" class="btn btn-ht-primary btn-sm mt-3">
                    <i class="bi bi-plus-lg me-1"></i> Nueva banda
                </a>
            </div>
        @else
            <div class="row g-4">
                @foreach ($bands as $band)
                    <div class="col-md-6 col-lg-4">
                        <article class="ht-card h-100 d-flex flex-column">
                            {{-- Portada --}}
                            @if ($band->coverUrl())
                                <img src="{{ $band->coverUrl() }}" alt="{{ $band->name }}"
                                     class="card-img-top"
                                     style="height: 160px; object-fit: cover;">
                            @else
                                <div class="card-img-top d-flex align-items-center justify-content-center"
                                     style="height: 160px; background: linear-gradient(135deg, var(--ht-dark) 0%, var(--ht-dark-2) 100%);">
                                    <i class="bi bi-music-note-beamed" style="font-size: 3rem; color: var(--ht-magenta); opacity: .6;"></i>
                                </div>
                            @endif

                            <div class="card-body p-4 d-flex flex-column">
                                {{-- Estado --}}
                                <div class="mb-2">
                                    @if ($band->status === 'approved')
                                        <span class="badge rounded-pill bg-success">
                                            <i class="bi bi-check-circle me-1"></i> Aprobada
                                        </span>
                                    @elseif ($band->status === 'rejected')
                                        <span class="badge rounded-pill bg-danger">
                                            <i class="bi bi-x-circle me-1"></i> Rechazada
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-warning text-dark">
                                            <i class="bi bi-hourglass-split me-1"></i> Pendiente
                                        </span>
                                    @endif
                                </div>

                                {{-- Nombre --}}
                                <h5 class="fw-bold mb-1">{{ $band->name }}</h5>

                                {{-- Tipo y ciudad --}}
                                <p class="text-muted small mb-2">
                                    @if ($band->entityType)
                                        {{ $band->entityType->name }}
                                    @endif
                                    @if ($band->city)
                                        · {{ $band->city->name }}
                                    @endif
                                </p>

                                {{-- Bio corta --}}
                                <p class="text-muted small mb-3">
                                    {{ $band->bio ? \Illuminate\Support\Str::limit(strip_tags($band->bio), 80) : 'Sin biografía.' }}
                                </p>

                                {{-- Acciones --}}
                                <div class="mt-auto d-flex gap-2">
                                    @if ($band->status === 'approved')
                                        <a href="{{ route('bands.show', $band->slug) }}"
                                           class="btn btn-sm btn-outline-secondary rounded-pill flex-fill"
                                           title="Ver en el sitio público">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('user.bands.edit', $band) }}"
                                       class="btn btn-sm btn-outline-primary rounded-pill flex-fill">
                                        <i class="bi bi-pencil me-1"></i> Editar
                                    </a>
                                    <form method="POST" action="{{ route('user.bands.destroy', $band) }}"
                                          onsubmit="return confirm('¿Eliminar esta banda? Esta acción no se puede deshacer.');">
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
                {{ $bands->links() }}
            </div>
        @endif

    </div>
@endsection