@extends('layouts.admin')

@section('title', 'Ver rol — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Detalle del rol</h1>
            <p class="text-muted mb-0">Permisos y usuarios asignados a este rol.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
            <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-dark rounded-pill">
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
                            <i class="bi bi-shield-lock fs-2" style="color: var(--ht-magenta);"></i>
                        </div>
                        <div>
                            <h1 class="h3 fw-bold mb-1">{{ ucfirst($role->name) }}</h1>
                            <p class="text-muted small mb-0">Guard: <code>{{ $role->guard_name }}</code></p>
                            @if (in_array($role->name, ['admin', 'editor', 'user']))
                                <span class="badge rounded-pill bg-light text-dark border mt-2">Rol del sistema</span>
                            @endif
                        </div>
                    </div>

                    {{-- Permisos --}}
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-key me-1" style="color: var(--ht-cyan);"></i>
                        Permisos ({{ $role->permissions->count() }})
                    </h6>

                    @if ($role->permissions->isEmpty())
                        <p class="text-muted small mb-0">Este rol no tiene permisos asignados.</p>
                    @else
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($role->permissions as $permission)
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: rgba(230,0,126,.1); color: var(--ht-magenta); font-weight: 600; border: 1px solid rgba(230,0,126,.3);">
                                    <i class="bi bi-key me-1"></i> {{ $permission->name }}
                                </span>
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
                            <span class="fw-semibold">#{{ $role->id }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Guard</span>
                            <span class="fw-semibold">{{ $role->guard_name }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Usuarios</span>
                            <span class="fw-semibold">{{ $role->users->count() }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Creado</span>
                            <span class="fw-semibold">{{ $role->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span class="text-muted">Actualizado</span>
                            <span class="fw-semibold">{{ $role->updated_at->format('d/m/Y H:i') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Usuarios con este rol --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-people me-1" style="color: var(--ht-magenta);"></i>
                        Usuarios con este rol
                    </h6>

                    @if ($role->users->isEmpty())
                        <p class="text-muted small mb-0">Ningún usuario tiene este rol todavía.</p>
                    @else
                        <ul class="list-unstyled mb-0">
                            @foreach ($role->users->take(10) as $user)
                                <li class="d-flex align-items-center gap-2 mb-2">
                                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width: 32px; height: 32px; font-size: .75rem;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="text-truncate">
                                        <div class="fw-semibold small text-truncate">{{ $user->name }}</div>
                                        <div class="text-muted small text-truncate">{{ $user->email }}</div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        @if ($role->users->count() > 10)
                            <div class="text-muted small mt-2">
                                y {{ $role->users->count() - 10 }} más...
                            </div>
                        @endif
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
                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-dark rounded-pill">
                            <i class="bi bi-pencil me-1"></i> Editar rol
                        </a>
                        @if (!in_array($role->name, ['admin', 'editor', 'user']))
                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                  onsubmit="return confirm('¿Eliminar este rol? Se quitará a todos los usuarios que lo tengan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger rounded-pill w-100">
                                    <i class="bi bi-trash me-1"></i> Eliminar
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection