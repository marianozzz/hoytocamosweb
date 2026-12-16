@extends('layouts.app')

@section('title', 'Nuevo evento — HoyTocamos')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- Cabecera --}}
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Nuevo evento</h1>
                        <p class="text-muted mb-0">Publica una fecha en el calendario. Quedará pendiente de aprobación.</p>
                    </div>
                    <a href="{{ route('user.events.index') }}" class="btn btn-outline-secondary rounded-pill">
                        <i class="bi bi-arrow-left me-1"></i> Volver a mis eventos
                    </a>
                </div>

                {{-- Aviso --}}
                <div class="alert alert-light border rounded-3 small mb-4">
                    <i class="bi bi-info-circle me-1" style="color: var(--ht-magenta);"></i>
                    Tu evento quedará <strong>pendiente de revisión</strong> hasta que el equipo lo apruebe.
                    Una vez aprobado, aparecerá en el calendario público.
                </div>

                {{-- Errores --}}
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Revisa los campos marcados en rojo.
                    </div>
                @endif

                <form method="POST" action="{{ route('user.events.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        {{-- Columna principal --}}
                        <div class="col-lg-8">
                            <div class="ht-card ht-card-static">
                                <div class="card-body p-4">

                                    {{-- Título --}}
                                    <div class="mb-3">
                                        <label for="title" class="form-label fw-semibold">Título del evento</label>
                                        <input type="text" id="title" name="title"
                                               class="form-control @error('title') is-invalid @enderror"
                                               value="{{ old('title') }}"
                                               placeholder="Noche de rock, Festival under..." required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Descripción --}}
                                    <div class="mb-0">
                                        <label for="description" class="form-label fw-semibold">Descripción</label>
                                        <textarea id="description" name="description" rows="6"
                                                  class="form-control @error('description') is-invalid @enderror"
                                                  placeholder="Detalles del evento, bandas invitadas, horarios...">{{ old('description') }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Columna lateral --}}
                        <div class="col-lg-4">
                            {{-- Lugar y fecha --}}
                            <div class="ht-card ht-card-static mb-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3">
                                        <i class="bi bi-geo-alt me-1" style="color: var(--ht-magenta);"></i>
                                        Lugar y fecha
                                    </h6>

                                    {{-- Tipo de evento --}}
                                    <div class="mb-3">
                                        <label for="event_type_id" class="form-label fw-semibold">Tipo de evento</label>
                                        <select id="event_type_id" name="event_type_id"
                                                class="form-select @error('event_type_id') is-invalid @enderror">
                                            <option value="">Sin definir</option>
                                            @foreach ($eventTypes as $type)
                                                <option value="{{ $type->id }}"
                                                    {{ old('event_type_id') == $type->id ? 'selected' : '' }}>
                                                    {{ $type->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('event_type_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Selector de venue (Livewire) --}}
                                    @livewire('venue-selector', [
                                        'venueId' => old('venue_id'),
                                        'address' => old('address'),
                                        'cityId' => old('city_id'),
                                    ])

                                    {{-- Fecha de inicio --}}
                                    <div class="mb-3 mt-3">
                                        <label for="starts_at" class="form-label fw-semibold">Fecha y hora de inicio</label>
                                        <input type="datetime-local" id="starts_at" name="starts_at"
                                               class="form-control @error('starts_at') is-invalid @enderror"
                                               value="{{ old('starts_at') }}" required>
                                        @error('starts_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Fecha de fin --}}
                                    <div class="mb-0">
                                        <label for="ends_at" class="form-label fw-semibold">Fecha y hora de fin</label>
                                        <input type="datetime-local" id="ends_at" name="ends_at"
                                               class="form-control @error('ends_at') is-invalid @enderror"
                                               value="{{ old('ends_at') }}">
                                        @error('ends_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Opcional.</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Portada --}}
                            <div class="ht-card ht-card-static mb-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3">
                                        <i class="bi bi-image me-1" style="color: var(--ht-cyan);"></i>
                                        Imagen de portada
                                    </h6>
                                    <input type="file" id="cover" name="cover" accept="image/*"
                                           class="form-control @error('cover') is-invalid @enderror">
                                    @error('cover')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Opcional. Máx. 2MB.</div>
                                </div>
                            </div>

                            {{-- Botones --}}
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-ht-primary">
                                    <i class="bi bi-check-lg me-1"></i> Enviar para revisión
                                </button>
                                <a href="{{ route('user.events.index') }}" class="btn btn-outline-secondary rounded-pill">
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