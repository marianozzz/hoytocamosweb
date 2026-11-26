@extends('layouts.admin')

@section('title', 'Ver usuario — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Detalle del usuario</h1>
            <p class="text-muted mb-0">Información completa del usuario en la comunidad.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-dark rounded-pill">
                <i class="bi bi-pencil me-1"></i> Editar
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- Columna principal --}}
        <div class="col-lg-8">
            {{-- Cabecera del usuario --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-4 flex-wrap">
                        @if ($user->avatarUrl())
                            <img src="{{ $user->avatarUrl() }}" alt="Avatar"
                                 class="rounded-circle"
                                 style="width: 96px; height: 96px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                 style="width: 96px; height: 96px; font-size: 2rem; font-weight: 700;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="flex-grow-1">
                            <h2 class="h4 fw-bold mb-1">{{ $user->name }}</h2>
                            <p class="text-muted mb-2">{{ $user->email }}</p>
                            <div class="d-flex flex-wrap gap-2">
                                @if ($user->isSuspended())
                                    <span class="badge rounded-pill bg-danger">
                                        <i class="bi bi-pause-circle me-1"></i> Suspendido
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-success">
                                        <i class="bi bi-check-circle me-1"></i> Activo
                                    </span>
                                @endif

                                @foreach ($user->roles as $role)
                                    @php
                                        $badge = match($role->name) {
                                            'admin' => 'bg-danger',
                                            'editor' => 'bg-warning text-dark',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge rounded-pill {{ $badge }}">{{ $role->name }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Géneros --}}
            @if ($user->genres->count() > 0)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-music-note-beamed me-1" style="color: var(--ht-cyan);"></i>
                            Gustos musicales
                        </h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($user->genres as $genre)
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: rgba(230,0,126,.1); color: var(--ht-magenta); font-weight: 600; border: 1px solid rgba(230,0,126,.3);">
                                    {{ $genre->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            {{-- Información --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-info-circle me-1" style="color: var(--ht-magenta);"></i>
                        Información
                    </h6>
                    <ul class="list-unstyled small mb-0">
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">ID</span>
                            <span class="fw-semibold">#{{ $user->id }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Email verificado</span>
                            <span class="fw-semibold">
                                @if ($user->email_verified_at)
                                    Sí ({{ $user->email_verified_at->format('d/m/Y') }})
                                @else
                                    No
                                @endif
                            </span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Registro</span>
                            <span class="fw-semibold">{{ $user->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span class="text-muted">Actualizado</span>
                            <span class="fw-semibold">{{ $user->updated_at->format('d/m/Y H:i') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Columna lateral --}}
        <div class="col-lg-4">
            {{-- Ubicación --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-geo-alt me-1" style="color: var(--ht-magenta);"></i>
                        Ubicación
                    </h6>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-2">
                            <span class="text-muted d-block">Ciudad</span>
                            <span class="fw-semibold">{{ $user->city?->name ?? 'Sin definir' }}</span>
                        </li>
                        <li class="mb-2">
                            <span class="text-muted d-block">Provincia</span>
                            <span class="fw-semibold">{{ $user->province?->name ?? 'Sin definir' }}</span>
                        </li>
                        <li>
                            <span class="text-muted d-block">País</span>
                            <span class="fw-semibold">{{ $user->country?->name ?? 'Sin definir' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Estado de la cuenta --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-shield-check me-1" style="color: var(--ht-cyan);"></i>
                        Estado de la cuenta
                    </h6>
                    @if ($user->isSuspended())
                        <p class="small mb-2">
                            <span class="badge rounded-pill bg-danger">Suspendido</span>
                        </p>
                        @if ($user->suspended_at)
                            <p class="text-muted small mb-0">
                                Suspendido el {{ $user->suspended_at->format('d/m/Y H:i') }}
                            </p>
                        @endif
                    @else
                        <p class="small mb-0">
                            <span class="badge rounded-pill bg-success">Activo</span>
                        </p>
                    @endif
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
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-dark rounded-pill">
                            <i class="bi bi-pencil me-1"></i> Editar usuario
                        </a>

                        @if ($user->isSuspended())
                            <form method="POST" action="{{ route('admin.users.reinstate', $user) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-success rounded-pill w-100"
                                        onclick="return confirm('¿Reactivar a este usuario?');">
                                    <i class="bi bi-play-circle me-1"></i> Reactivar cuenta
                                </button>
                            </form>
                        @else
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.suspend', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-warning rounded-pill w-100"
                                            onclick="return confirm('¿Suspender a este usuario? No podrá acceder hasta que lo reactives.');">
                                        <i class="bi bi-pause-circle me-1"></i> Suspender cuenta
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn btn-outline-secondary rounded-pill w-100" disabled>
                                    <i class="bi bi-pause-circle me-1"></i> No puedes suspenderte
                                </button>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection