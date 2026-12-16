@extends('layouts.app')

@section('title', 'Nueva banda — HoyTocamos')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- Cabecera --}}
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Nueva banda o artista</h1>
                        <p class="text-muted mb-0">Crea tu proyecto. Quedará pendiente de aprobación.</p>
                    </div>
                    <a href="{{ route('user.bands.index') }}" class="btn btn-outline-secondary rounded-pill">
                        <i class="bi bi-arrow-left me-1"></i> Volver a mis bandas
                    </a>
                </div>

                {{-- Aviso --}}
                <div class="alert alert-light border rounded-3 small mb-4">
                    <i class="bi bi-info-circle me-1" style="color: var(--ht-magenta);"></i>
                    Tu banda quedará <strong>pendiente de revisión</strong> hasta que el equipo la apruebe.
                    Una vez aprobada, aparecerá en la sección pública de bandas.
                </div>

                {{-- Errores --}}
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Revisa los campos marcados en rojo.
                    </div>
                @endif

                <form method="POST" action="{{ route('user.bands.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        {{-- Columna principal --}}
                        <div class="col-lg-8">
                            <div class="ht-card ht-card-static">
                                <div class="card-body p-4">

                                    {{-- Nombre --}}
                                    <div class="mb-3">
                                        <label for="name" class="form-label fw-semibold">Nombre</label>
                                        <input type="text" id="name" name="name"
                                               class="form-control @error('name') is-invalid @enderror"
                                               value="{{ old('name') }}"
                                               placeholder="Nombre de la banda, artista o proyecto" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Tipo de entidad --}}
                                    <div class="mb-3">
                                        <label for="entity_type_id" class="form-label fw-semibold">Tipo</label>
                                        <select id="entity_type_id" name="entity_type_id"
                                                class="form-select @error('entity_type_id') is-invalid @enderror">
                                            <option value="">Sin definir</option>
                                            @foreach ($entityTypes as $type)
                                                <option value="{{ $type->id }}"
                                                    {{ old('entity_type_id') == $type->id ? 'selected' : '' }}>
                                                    {{ $type->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('entity_type_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Bio --}}
                                    <div class="mb-3">
                                        <label for="bio" class="form-label fw-semibold">Biografía</label>
                                        <textarea id="bio" name="bio" rows="5"
                                                  class="form-control @error('bio') is-invalid @enderror"
                                                  placeholder="Descripción, historia, estilo... (opcional)">{{ old('bio') }}</textarea>
                                        @error('bio')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Fecha de formación --}}
                                    <div class="mb-3">
                                        <label for="founded_at" class="form-label fw-semibold">Fecha de formación</label>
                                        <input type="date" id="founded_at" name="founded_at"
                                               class="form-control @error('founded_at') is-invalid @enderror"
                                               value="{{ old('founded_at') }}">
                                        @error('founded_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Opcional.</div>
                                    </div>

                                    {{-- Géneros --}}
                                    <div class="mb-0">
                                        <label class="form-label fw-semibold">Géneros / disciplinas</label>
                                        <p class="text-muted small mb-2">Selecciona los géneros o disciplinas que practica.</p>
                                        @php $selectedGenres = old('genres', []); @endphp
                                        <div class="row row-cols-2 row-cols-md-3 g-2">
                                            @foreach ($genres as $genre)
                                                <div class="col">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                               name="genres[]" value="{{ $genre->id }}"
                                                               id="genre-{{ $genre->id }}"
                                                               {{ in_array($genre->id, $selectedGenres) ? 'checked' : '' }}>
                                                        <label class="form-check-label small" for="genre-{{ $genre->id }}">
                                                            {{ $genre->name }}
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        @error('genres')
                                            <div class="text-danger small mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Columna lateral --}}
                        <div class="col-lg-4">
                            {{-- Origen (Livewire) --}}
                            <div class="ht-card ht-card-static mb-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3">
                                        <i class="bi bi-geo-alt me-1" style="color: var(--ht-magenta);"></i>
                                        Origen
                                    </h6>
                                    @livewire('location-selector', [
                                        'countryId' => old('country_id'),
                                        'provinceId' => old('province_id'),
                                        'cityId' => old('city_id'),
                                    ])
                                </div>
                            </div>

                            {{-- Portada --}}
                            <div class="ht-card ht-card-static mb-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3">
                                        <i class="bi bi-image me-1" style="color: var(--ht-cyan);"></i>
                                        Imagen principal
                                    </h6>
                                    <input type="file" id="cover" name="cover" accept="image/*"
                                           class="form-control @error('cover') is-invalid @enderror">
                                    @error('cover')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Opcional. Máx. 2MB.</div>
                                </div>
                            </div>

                            {{-- Galería --}}
                            <div class="ht-card ht-card-static mb-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3">
                                        <i class="bi bi-images me-1" style="color: #b8a400;"></i>
                                        Galería de fotos
                                    </h6>
                                    <input type="file" id="gallery" name="gallery[]" accept="image/*"
                                           class="form-control @error('gallery') is-invalid @enderror" multiple>
                                    @error('gallery')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Opcional. Puedes seleccionar varias imágenes.</div>
                                </div>
                            </div>

                            {{-- Botones --}}
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-ht-primary">
                                    <i class="bi bi-check-lg me-1"></i> Enviar para revisión
                                </button>
                                <a href="{{ route('user.bands.index') }}" class="btn btn-outline-secondary rounded-pill">
                                    Cancelar
                                </a>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection