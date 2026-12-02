@extends('layouts.admin')

@section('title', 'Ver ciudad — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Detalle de la ciudad</h1>
            <p class="text-muted mb-0">Información de la ciudad y su ubicación.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.cities.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
            <a href="{{ route('admin.cities.edit', $city) }}" class="btn btn-dark rounded-pill">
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
                            <i class="bi bi-building fs-2" style="color: var(--ht-magenta);"></i>
                        </div>
                        <div>
                            <h1 class="h3 fw-bold mb-1">{{ $city->name }}</h1>
                            <p class="text-muted small mb-0">
                                <i class="bi bi-map me-1"></i>
                                {{ $city->province->name }}
                                @if ($city->province->country)
                                    · {{ $city->province->country->name }}
                                @endif
                            </p>
                        </div>
                    </div>

                    {{-- Ubicación --}}
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-geo-alt me-1" style="color: var(--ht-cyan);"></i>
                        Ubicación
                    </h6>

                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                                 style="width: 40px; height: 40px; background: rgba(0,224,208,.12);">
                                <i class="bi bi-map" style="color: var(--ht-cyan);"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Provincia</div>
                                <a href="{{ route('admin.provinces.show', $city->province) }}"
                                   class="fw-semibold text-decoration-none">
                                    {{ $city->province->name }}
                                </a>
                            </div>
                        </div>

                        @if ($city->province->country)
                            <div class="d-flex align-items-center gap-3">
                                <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                                     style="width: 40px; height: 40px; background: rgba(255,230,0,.18);">
                                    <i class="bi bi-globe-americas" style="color: #b8a400;"></i>
                                </div>
                                <div>
                                    <div class="text-muted small">País</div>
                                    <a href="{{ route('admin.countries.show', $city->province->country) }}"
                                       class="fw-semibold text-decoration-none">
                                        {{ $city->province->country->name }}
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>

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
                            <span class="fw-semibold">#{{ $city->id }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Provincia</span>
                            <span class="fw-semibold">{{ $city->province->name }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">País</span>
                            <span class="fw-semibold">{{ $city->province->country?->name ?? '—' }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Creado</span>
                            <span class="fw-semibold">{{ $city->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span class="text-muted">Actualizado</span>
                            <span class="fw-semibold">{{ $city->updated_at->format('d/m/Y H:i') }}</span>
                        </li>
                    </ul>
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
                        <a href="{{ route('admin.cities.edit', $city) }}" class="btn btn-dark rounded-pill">
                            <i class="bi bi-pencil me-1"></i> Editar ciudad
                        </a>
                        <form method="POST" action="{{ route('admin.cities.destroy', $city) }}"
                              onsubmit="return confirm('¿Eliminar esta ciudad?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger rounded-pill w-100">
                                <i class="bi bi-trash me-1"></i> Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection