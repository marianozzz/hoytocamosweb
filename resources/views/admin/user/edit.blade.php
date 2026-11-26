@extends('layouts.admin')

@section('title', 'Editar usuario — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Editar usuario</h1>
            <p class="text-muted mb-0">Gestiona el nombre, los roles y el estado de la cuenta.</p>
        </div>
        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left me-1"></i> Volver al detalle
        </a>
    </div>

    {{-- Errores generales --}}
    @if ($errors->any())
        <div class="alert alert-danger rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Revisa los campos marcados en rojo.
        </div>
    @endif

    {{-- Mensaje de éxito --}}
    @if (session('status'))
        <div class="alert alert-success rounded-3" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="row g-4">
            {{-- Columna principal --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-person me-1" style="color: var(--ht-magenta);"></i>
                            Datos de la cuenta
                        </h6>

                        {{-- Nombre --}}
                        <div class="mb-0">
                            <label for="name" class="form-label fw-semibold">Nombre</label>
                            <input type="text" id="name" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Solo corrige el nombre si es ofensivo o tiene errores tipográficos.
                            </div>
                        </div>

                        <hr class="my-4">

                        {{-- Datos de solo lectura --}}
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-lock me-1" style="color: var(--ht-cyan);"></i>
                            Datos de solo lectura
                        </h6>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control" value="{{ $user->email }}" disabled readonly>
                                <div class="form-text">El usuario gestiona su email desde su perfil.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Contraseña</label>
                                <input type="text" class="form-control" value="••••••••" disabled readonly>
                                <div class="form-text">El usuario la cambia desde su perfil.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Ubicación</label>
                                <input type="text" class="form-control"
                                       value="{{ $user->city?->name ?? 'Sin definir' }}{{ $user->province ? ', ' . $user->province->name : '' }}"
                                       disabled readonly>
                                <div class="form-text">El usuario gestiona su ubicación desde su perfil.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Registro</label>
                                <input type="text" class="form-control"
                                       value="{{ $user->created_at->format('d/m/Y H:i') }}" disabled readonly>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Columna lateral --}}
            <div class="col-lg-4">
                {{-- Roles --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-shield-lock me-1" style="color: var(--ht-magenta);"></i>
                            Roles
                        </h6>

                        @php
                            $selectedRoles = old('roles', $user->roles->pluck('name')->toArray());
                        @endphp

                        @forelse ($roles as $role)
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox"
                                       name="roles[]" value="{{ $role->name }}"
                                       id="role-{{ $role->id }}"
                                       {{ in_array($role->name, $selectedRoles) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="role-{{ $role->id }}">
                                    {{ ucfirst($role->name) }}
                                </label>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">No hay roles definidos.</p>
                        @endforelse

                        @error('roles')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Estado de la cuenta --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-gear me-1" style="color: var(--ht-cyan);"></i>
                            Estado de la cuenta
                        </h6>

                        <div class="d-flex align-items-center gap-2 mb-3">
                            @if ($user->isSuspended())
                                <span class="badge rounded-pill bg-danger">
                                    <i class="bi bi-pause-circle me-1"></i> Suspendido
                                </span>
                            @else
                                <span class="badge rounded-pill bg-success">
                                    <i class="bi bi-check-circle me-1"></i> Activo
                                </span>
                            @endif
                        </div>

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

                {{-- Botones --}}
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark rounded-pill">
                        <i class="bi bi-check-lg me-1"></i> Guardar cambios
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary rounded-pill">
                        Cancelar
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection