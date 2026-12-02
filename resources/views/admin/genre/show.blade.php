@extends('layouts.admin')

@section('title', 'Ver género — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Detalle del género</h1>
            <p class="text-muted mb-0">Bandas que lo practican y usuarios que lo escuchan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.genres.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
            <a href="{{ route('admin.genres.edit', $genre) }}" class="btn btn-dark rounded-pill">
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
                            <i class="bi bi-music-note-beamed fs-2" style="color: var(--ht-magenta);"></i>
                        </div>
                        <div>
                            <h1 class="h3 fw-bold mb-1">{{ $genre->name }}</h1>
                            <p class="text-muted small mb-0"><code>{{ $genre->slug }}</code></p>
                        </div>
                    </div>

                    {{-- Bandas --}}
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-music-note-list me-1" style="color: var(--ht-cyan);"></i>
                        Bandas / artistas ({{ $genre->bands->count() }})
                    </h6>

                    @if ($genre->bands->isEmpty())
                        <p class="text-muted small mb-0">Ninguna banda practica este género todavía.</p>
                    @else
                        <div class="row g-3">
                            @foreach ($genre->bands as $band)
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 d-flex align-items-center gap-3">
                                        @if ($band->coverUrl())
                                            <img src="{{ $band->coverUrl() }}" alt="{{ $band->name }}"
                                                 class="rounded-3"
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="rounded-3 bg-light d-flex align-items-center justify-content-center"
                                                 style="width: 40px; height: 40px;">
                                                <i class="bi bi-music-note text-muted"></i>
                                            </div>
                                        @endif
                                        <div class="text-truncate">
                                            <a href="{{ route('admin.bands.show', $band) }}"
                                               class="fw-semibold small text-decoration-none text-dark text-truncate d-block">
                                                {{ $band->name }}
                                            </a>
                                            <div class="text-muted small">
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

                    {{-- Usuarios --}}
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-people me-1" style="color: var(--ht-magenta);"></i>
                        Usuarios que lo escuchan ({{ $genre->users->count() }})
                    </h6>

                    @if ($genre->users->isEmpty())
                        <p class="text-muted small mb-0">Ningún usuario ha marcado este género en sus gustos.</p>
                    @else
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($genre->users as $user)
                                <a href="{{ route('admin.users.show', $user) }}"
                                   class="d-flex align-items-center gap-2 text-decoration-none text-dark border rounded-pill px-3 py-1">
                                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                         style="width: 24px; height: 24px; font-size: .65rem;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="small">{{ $user->name }}</span>
                                </a>
                            @endforeach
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
                            <span class="fw-semibold">#{{ $genre->id }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Bandas</span>
                            <span class="fw-semibold">{{ $genre->bands->count() }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Usuarios</span>
                            <span class="fw-semibold">{{ $genre->users->count() }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Creado</span>
                            <span class="fw-semibold">{{ $genre->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span class="text-muted">Actualizado</span>
                            <span class="fw-semibold">{{ $genre->updated_at->format('d/m/Y H:i') }}</span>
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
                        <a href="{{ route('admin.genres.edit', $genre) }}" class="btn btn-dark rounded-pill">
                            <i class="bi bi-pencil me-1"></i> Editar género
                        </a>
                        <form method="POST" action="{{ route('admin.genres.destroy', $genre) }}"
                              onsubmit="return confirm('¿Eliminar este género? Se quitará de las bandas y usuarios que lo tengan.');">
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