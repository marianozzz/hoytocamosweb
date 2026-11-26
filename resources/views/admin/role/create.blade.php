@extends('layouts.admin')

@section('title', 'Nuevo rol — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Nuevo rol</h1>
            <p class="text-muted mb-0">Crea un rol y asígnale permisos.</p>
        </div>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left me-1"></i> Volver al listado
        </a>
    </div>

    {{-- Errores generales --}}
    @if ($errors->any())
        <div class="alert alert-danger rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Revisa los campos marcados en rojo.
        </div>
    @endif

    <form method="POST" action="{{ route('admin.roles.store') }}">
        @csrf

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        {{-- Nombre --}}
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nombre del rol</label>
                            <input type="text" id="name" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   placeholder="moderador, colaborador, prensa..."
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Usa un nombre corto, en minúsculas y sin espacios.</div>
                        </div>

                        {{-- Permisos --}}
                        <div class="mb-0">
                            <label class="form-label fw-semibold">Permisos</label>
                            <p class="text-muted small mb-2">Selecciona los permisos que tendrá este rol.</p>

                            @php
                                $selected = old('permissions', []);
                            @endphp

                            <div class="row row-cols-1 row-cols-md-2 g-2">
                                @foreach ($permissions as $permission)
                                    <div class="col">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   name="permissions[]" value="{{ $permission->name }}"
                                                   id="perm-{{ $permission->id }}"
                                                   {{ in_array($permission->name, $selected) ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="perm-{{ $permission->id }}">
                                                {{ $permission->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @error('permissions')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- Columna lateral --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-info-circle me-1" style="color: var(--ht-cyan);"></i>
                            Información
                        </h6>
                        <ul class="list-unstyled small mb-0">
                            <li class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Guard</span>
                                <span class="fw-semibold">web</span>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span class="text-muted">Permisos disponibles</span>
                                <span class="fw-semibold">{{ $permissions->count() }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Botones --}}
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark rounded-pill">
                        <i class="bi bi-check-lg me-1"></i> Guardar rol
                    </button>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary rounded-pill">
                        Cancelar
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection