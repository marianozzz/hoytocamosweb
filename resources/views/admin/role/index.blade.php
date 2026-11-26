@extends('layouts.admin')

@section('title', 'Roles — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Roles y permisos</h1>
            <p class="text-muted mb-0">Gestiona los roles y los permisos asociados a cada uno.</p>
        </div>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-dark rounded-pill">
            <i class="bi bi-plus-lg me-1"></i> Nuevo rol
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

    @if ($roles->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-shield-lock fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-0">Aún no hay roles definidos.</p>
                <p class="text-muted small">Crea el primero con el botón "Nuevo rol".</p>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($roles as $role)
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100 role-card">
                        <div class="card-body p-4 d-flex flex-column">

                            {{-- Cabecera: icono + nombre + badge de sistema --}}
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width: 48px; height: 48px; background: rgba(230,0,126,.1);">
                                    <i class="bi bi-shield-lock fs-4" style="color: var(--ht-magenta);"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fw-bold mb-0">{{ ucfirst($role->name) }}</h5>
                                    <div class="text-muted small">{{ $role->guard_name }}</div>
                                </div>
                                @if (in_array($role->name, ['admin', 'editor', 'user']))
                                    <span class="badge rounded-pill bg-light text-dark border">Sistema</span>
                                @endif
                            </div>

                            {{-- Métricas --}}
                            <div class="d-flex gap-3 mb-3">
                                <div class="flex-fill text-center p-2 rounded-3 bg-light">
                                    <div class="fw-bold fs-5">{{ $role->users_count }}</div>
                                    <div class="text-muted small">Usuarios</div>
                                </div>
                                <div class="flex-fill text-center p-2 rounded-3 bg-light">
                                    <div class="fw-bold fs-5">{{ $role->permissions_count }}</div>
                                    <div class="text-muted small">Permisos</div>
                                </div>
                            </div>

                            {{-- Acciones --}}
                            <div class="mt-auto d-flex gap-2">
                                <a href="{{ route('admin.roles.show', $role) }}"
                                   class="btn btn-sm btn-outline-secondary rounded-pill flex-fill">
                                    <i class="bi bi-eye me-1"></i> Ver
                                </a>
                                <a href="{{ route('admin.roles.edit', $role) }}"
                                   class="btn btn-sm btn-dark rounded-pill flex-fill">
                                    <i class="bi bi-pencil me-1"></i> Editar
                                </a>
                                @if (!in_array($role->name, ['admin', 'editor', 'user']))
                                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                          onsubmit="return confirm('¿Eliminar este rol? Se quitará a todos los usuarios que lo tengan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"
                                                title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Paginación --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $roles->links() }}
        </div>
    @endif

    {{-- Efecto hover --}}
    <style>
        .role-card {
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .role-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(230, 0, 126, .12) !important;
        }
    </style>
@endsection