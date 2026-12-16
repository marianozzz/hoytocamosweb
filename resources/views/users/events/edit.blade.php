@extends('layouts.app')

@section('title', 'Editar evento — HoyTocamos')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- Cabecera --}}
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Editar evento</h1>
                        <p class="text-muted mb-0">Modifica los datos de tu fecha.</p>
                    </div>
                    <a href="{{ route('user.events.index') }}" class="btn btn-outline-secondary rounded-pill">
                        <i class="bi bi-arrow-left me-1"></i> Volver a mis eventos
                    </a>
                </div>

                {{-- Aviso --}}
                <div class="alert alert-warning border rounded-3 small mb-4">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Al guardar cambios, tu evento volverá a <strong>revisión</strong> hasta que el equipo lo apruebe de nuevo.
                </div>

                {{-- Errores --}}
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Revisa los campos marcados en rojo.
                    </div>
                @endif

                {{-- Mensajes --}}
                @if (session('status'))
                    <div class="alert alert-success rounded-3" role="alert">
                        <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('user.events.update', $event) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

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
                                               value="{{ old('title', $event->title) }}" required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Slug (solo lectura) --}}
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Slug actual</label>
                                        <input type="text" class="form-control" value="{{ $event->slug }}" disabled readonly>
                                        <div class="form-text">El slug se regenera automáticamente si cambias el título.</div>
                                    </div>

                                    {{-- Descripción --}}
                                    <div class="mb-0">
                                        <label for="description" class="form-label fw-semibold">Descripción</label>
                                        <textarea id="description" name="description" rows="6"
                                                  class="form-control @error('description') is-invalid @enderror"
                                                  placeholder="Detalles del evento, bandas invitadas, horarios...">{{ old('description', $event->description) }}</textarea>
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
                                                    {{ old('event_type_id', $event->event_type_id) == $type->id ? 'selected' : '' }}>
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
                                        'venueId' => old('venue_id', $event->venue_id),
                                        'address' => old('address', $event->address),
                                        'cityId' => old('city_id', $event->city_id),
                                    ])

                                    {{-- Fecha de inicio --}}
                                    <div class="mb-3 mt-3">
                                        <label for="starts_at" class="form-label fw-semibold">Fecha y hora de inicio</label>
                                        <input type="datetime-local" id="starts_at" name="starts_at"
                                               class="form-control @error('starts_at') is-invalid @enderror"
                                               value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required>
                                        @error('starts_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Fecha de fin --}}
                                    <div class="mb-0">
                                        <label for="ends_at" class="form-label fw-semibold">Fecha y hora de fin</label>
                                        <input type="datetime-local" id="ends_at" name="ends_at"
                                               class="form-control @error('ends_at') is-invalid @enderror"
                                               value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}">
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

                                    @if ($event->coverUrl())
                                        <div class="mb-3">
                                            <img src="{{ $event->coverUrl() }}" alt="Portada actual"
                                                 class="img-fluid rounded-3 w-100"
                                                 style="max-height: 160px; object-fit: cover;">
                                            <div class="form-text mt-1">Portada actual</div>
                                        </div>
                                    @endif

                                    <input type="file" id="cover" name="cover" accept="image/*"
                                           class="form-control @error('cover') is-invalid @enderror">
                                    @error('cover')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Sube una nueva para reemplazar la actual.</div>
                                </div>
                            </div>

                            {{-- Botones --}}
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-ht-primary">
                                    <i class="bi bi-check-lg me-1"></i> Guardar y enviar a revisión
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