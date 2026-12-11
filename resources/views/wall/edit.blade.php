@extends('layouts.app')

@section('title', 'Editar publicación — HoyTocamos')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- Cabecera --}}
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Editar publicación</h1>
                        <p class="text-muted mb-0">Modifica el contenido o la visibilidad de tu post.</p>
                    </div>
                    <a href="{{ route('wall.index') }}" class="btn btn-outline-secondary rounded-pill">
                        <i class="bi bi-arrow-left me-1"></i> Volver al muro
                    </a>
                </div>

                {{-- Errores generales --}}
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Revisa los campos marcados en rojo.
                    </div>
                @endif

                {{-- Formulario --}}
                <div class="ht-card ht-card-static">
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('wall.update', $wallPost) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- Cuerpo --}}
                            <div class="mb-3">
                                <label for="body" class="form-label fw-semibold">Contenido</label>
                                <textarea id="body" name="body" rows="5"
                                          class="form-control @error('body') is-invalid @enderror"
                                          required>{{ old('body', $wallPost->body) }}</textarea>
                                @error('body')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Imagen actual --}}
                            @if ($wallPost->imageUrl())
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Imagen actual</label>
                                    <div class="position-relative">
                                        <img src="{{ $wallPost->imageUrl() }}" alt="Imagen actual"
                                             class="img-fluid rounded-3 w-100"
                                             style="max-height: 300px; object-fit: cover;">
                                    </div>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox"
                                               name="remove_image" id="remove_image" value="1">
                                        <label class="form-check-label small text-danger" for="remove_image">
                                            Eliminar imagen actual
                                        </label>
                                    </div>
                                </div>
                            @endif

                            {{-- Nueva imagen --}}
                            <div class="mb-3">
                                <label for="image" class="form-label fw-semibold">
                                    {{ $wallPost->imageUrl() ? 'Reemplazar imagen' : 'Añadir imagen' }}
                                </label>
                                <input type="file" id="image" name="image" accept="image/*"
                                       class="form-control @error('image') is-invalid @enderror">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Opcional. Máx. 2MB.</div>
                            </div>

                            {{-- Visibilidad --}}
                            <div class="mb-4">
                                <label for="visibility" class="form-label fw-semibold">Visibilidad</label>
                                <select id="visibility" name="visibility"
                                        class="form-select @error('visibility') is-invalid @enderror">
                                    <option value="public" {{ old('visibility', $wallPost->visibility) === 'public' ? 'selected' : '' }}>
                                        Público — lo ve todo el mundo
                                    </option>
                                    <option value="followers" {{ old('visibility', $wallPost->visibility) === 'followers' ? 'selected' : '' }}>
                                        Seguidores — solo lo ven tus seguidores
                                    </option>
                                    <option value="private" {{ old('visibility', $wallPost->visibility) === 'private' ? 'selected' : '' }}>
                                        Solo yo — nadie más lo ve
                                    </option>
                                </select>
                                @error('visibility')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Botones --}}
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <a href="{{ route('wall.index') }}" class="btn btn-outline-secondary rounded-pill">
                                    Cancelar
                                </a>
                                <button type="submit" class="btn btn-ht-primary">
                                    <i class="bi bi-check-lg me-1"></i> Guardar cambios
                                </button>
                            </div>
                        </form>

                        {{-- Eliminar post (fuera del formulario de edición) --}}
                        <hr class="my-4">
                        <form method="POST" action="{{ route('wall.destroy', $wallPost) }}"
                              onsubmit="return confirm('¿Eliminar esta publicación? Esta acción no se puede deshacer.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger rounded-pill w-100">
                                <i class="bi bi-trash me-1"></i> Eliminar publicación
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection