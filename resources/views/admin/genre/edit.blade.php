@extends('layouts.admin')

@section('title', 'Editar género — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Editar género</h1>
            <p class="text-muted mb-0">Modifica el nombre del género.</p>
        </div>
        <a href="{{ route('admin.genres.show', $genre) }}" class="btn btn-outline-secondary rounded-pill">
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

    <form method="POST" action="{{ route('admin.genres.update', $genre) }}">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        {{-- Nombre --}}
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nombre del género</label>
                            <input type="text" id="name" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $genre->name) }}"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Slug (solo lectura) --}}
                        <div class="mb-0">
                            <label class="form-label fw-semibold">Slug actual</label>
                            <input type="text" class="form-control" value="{{ $genre->slug }}" disabled readonly>
                            <div class="form-text">El slug se regenera automáticamente si cambias el nombre.</div>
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
                                <span class="text-muted">ID</span>
                                <span class="fw-semibold">#{{ $genre->id }}</span>
                            </li>
                            <li class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Bandas</span>
                                <span class="fw-semibold">{{ $genre->bands()->count() }}</span>
                            </li>
                            <li class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Usuarios</span>
                                <span class="fw-semibold">{{ $genre->users()->count() }}</span>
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

                {{-- Botones --}}
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark rounded-pill">
                        <i class="bi bi-check-lg me-1"></i> Guardar cambios
                    </button>
                    <a href="{{ route('admin.genres.index') }}" class="btn btn-outline-secondary rounded-pill">
                        Cancelar
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection