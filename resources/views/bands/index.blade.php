@extends('layouts.app')

@section('title', 'Bandas y artistas — HoyTocamos')

@section('content')
    <div class="container py-5">

        {{-- Cabecera --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h1 class="display-5 fw-bold mb-1">Bandas y artistas</h1>
                <p class="text-muted mb-0">Los proyectos que hacen vibrar la escena under.</p>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-calendar-event me-1"></i> Ver calendario
            </a>
        </div>

        {{-- Filtros --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('bands.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label for="search" class="form-label fw-semibold small mb-1">Buscar</label>
                        <input type="text" id="search" name="search" class="form-control form-control-sm"
                               value="{{ request('search') }}" placeholder="Nombre de la banda o artista...">
                    </div>
                    <div class="col-md-3">
                        <label for="entity_type" class="form-label fw-semibold small mb-1">Tipo</label>
                        <select id="entity_type" name="entity_type" class="form-select form-select-sm">
                            <option value="">Todos los tipos</option>
                            @foreach ($entityTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ request('entity_type') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="genre" class="form-label fw-semibold small mb-1">Género</label>
                        <select id="genre" name="genre" class="form-select form-select-sm">
                            <option value="">Todos los géneros</option>
                            @foreach ($genres as $genre)
                                <option value="{{ $genre->id }}"
                                    {{ request('genre') == $genre->id ? 'selected' : '' }}>
                                    {{ $genre->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-dark rounded-pill w-100">
                            <i class="bi bi-funnel me-1"></i> Filtrar
                        </button>
                        @if (request()->hasAny(['search', 'entity_type', 'genre']))
                            <a href="{{ route('bands.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill"
                               title="Limpiar filtros">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- Listado --}}
        @if ($bands->isEmpty())
            <div class="ht-news text-center py-5">
                <i class="bi bi-music-note-list fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-0">No hay bandas o artistas con estos criterios.</p>
                @if (request()->hasAny(['search', 'entity_type', 'genre']))
                    <a href="{{ route('bands.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill mt-3">
                        Limpiar filtros
                    </a>
                @endif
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
                                     style="height: 200px; object-fit: cover;">
                            @else
                                <div class="card-img-top d-flex align-items-center justify-content-center"
                                     style="height: 200px; background: linear-gradient(135deg, var(--ht-dark) 0%, var(--ht-dark-2) 100%);">
                                    <i class="bi bi-music-note-beamed" style="font-size: 4rem; color: var(--ht-magenta); opacity: .6;"></i>
                                </div>
                            @endif

                            <div class="card-body p-4 d-flex flex-column">
                                {{-- Tipo de entidad --}}
                                @if ($band->entityType)
                                    <span class="badge rounded-pill align-self-start mb-2"
                                          style="background: rgba(230,0,126,.1); color: var(--ht-magenta); font-weight: 600; border: 1px solid rgba(230,0,126,.3);">
                                        {{ $band->entityType->name }}
                                    </span>
                                @endif

                                {{-- Nombre --}}
                                <h5 class="fw-bold mb-2">{{ $band->name }}</h5>

                                {{-- Origen --}}
                                @if ($band->city)
                                    <p class="ht-venue mb-2">
                                        <i class="bi bi-geo-alt me-1"></i>
                                        {{ $band->city->name }}
                                        @if ($band->province)
                                            , {{ $band->province->name }}
                                        @endif
                                    </p>
                                @endif

                                {{-- Bio corta --}}
                                <p class="text-muted small mb-3">
                                    {{ $band->bio ? \Illuminate\Support\Str::limit(strip_tags($band->bio), 100) : 'Sin biografía.' }}
                                </p>

                                {{-- Géneros --}}
                                @if ($band->genres->count() > 0)
                                    <div class="d-flex flex-wrap gap-1 mb-3">
                                        @foreach ($band->genres->take(3) as $genre)
                                            <span class="badge rounded-pill bg-light text-dark border"
                                                  style="font-size: .7rem;">
                                                {{ $genre->name }}
                                            </span>
                                        @endforeach
                                        @if ($band->genres->count() > 3)
                                            <span class="badge rounded-pill bg-light text-muted border"
                                                  style="font-size: .7rem;">
                                                +{{ $band->genres->count() - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                {{-- Enlace --}}
                                <div class="mt-auto">
                                    <a href="{{ route('bands.show', $band->slug) }}"
                                       class="btn btn-sm btn-outline-dark rounded-pill w-100">
                                        Ver perfil <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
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