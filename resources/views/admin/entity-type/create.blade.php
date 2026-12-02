@extends('layouts.admin')

@section('title', 'Nuevo tipo de entidad — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Nuevo tipo de entidad</h1>
            <p class="text-muted mb-0">Añade un tipo de entidad al catálogo.</p>
        </div>
        <a href="{{ route('admin.entity-types.index') }}" class="btn btn-outline-secondary rounded-pill">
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

    <form method="POST" action="{{ route('admin.entity-types.store') }}">
        @csrf

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        {{-- Nombre --}}
                        <div class="mb-0">
                            <label for="name" class="form-label fw-semibold">Nombre del tipo</label>
                            <input type="text" id="name" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   placeholder="Banda, Artista solista, Pintor, Poeta..."
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">El slug se genera automáticamente a partir del nombre.</div>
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
                            <li class="d-flex justify-content-between">
                                <span class="text-muted">Bandas / artistas</span>
                                <span class="fw-semibold">0</span>
                            </li>
                        </ul>
                        <div class="form-text mt-3">
                            Después de crear el tipo, podrás asignarlo a bandas, artistas y otros proyectos.
                        </div>
                    </div>
                </div>

                {{-- Botones --}}
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark rounded-pill">
                        <i class="bi bi-check-lg me-1"></i> Guardar tipo
                    </button>
                    <a href="{{ route('admin.entity-types.index') }}" class="btn btn-outline-secondary rounded-pill">
                        Cancelar
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection