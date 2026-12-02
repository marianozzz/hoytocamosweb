@extends('layouts.admin')

@section('title', 'Ver país — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Detalle del país</h1>
            <p class="text-muted mb-0">Provincias y ciudades asociadas.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.countries.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
            <a href="{{ route('admin.countries.edit', $country) }}" class="btn btn-dark rounded-pill">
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
                            <i class="bi bi-globe-americas fs-2" style="color: var(--ht-magenta);"></i>
                        </div>
                        <div>
                            <h1 class="h3 fw-bold mb-1">{{ $country->name }}</h1>
                            <p class="text-muted small mb-0">
                                <code>{{ $country->slug }}</code>
                                @if ($country->code)
                                    · Código ISO: <strong>{{ strtoupper($country->code) }}</strong>
                                @endif
                            </p>
                        </div>
                    </div>

                    {{-- Provincias --}}
                    <hr class="my-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-map me-1" style="color: var(--ht-cyan);"></i>
                            Provincias ({{ $country->provinces->count() }})
                        </h6>
                        <a href="{{ route('admin.provinces.create', ['country_id' => $country->id]) }}"
                           class="btn btn-sm btn-outline-secondary rounded-pill">
                            <i class="bi bi-plus-lg me-1"></i> Añadir provincia
                        </a>
                    </div>

                    @if ($country->provinces->isEmpty())
                        <p class="text-muted small mb-0">Este país aún no tiene provincias cargadas.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Provincia</th>
                                        <th>Ciudades</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($country->provinces as $province)
                                        <tr>
                                            <td class="fw-semibold">{{ $province->name }}</td>
                                            <td>
                                                <span class="badge rounded-pill bg-light text-dark border">
                                                    <i class="bi bi-building me-1"></i> {{ $province->cities_count }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.provinces.show', $province) }}"
                                                   class="btn btn-sm btn-outline-secondary rounded-pill" title="Ver">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.provinces.edit', $province) }}"
                                                   class="btn btn-sm btn-outline-primary rounded-pill" title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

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
                            <span class="fw-semibold">#{{ $country->id }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Código ISO</span>
                            <span class="fw-semibold">
                                {{ $country->code ? strtoupper($country->code) : '—' }}
                            </span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Provincias</span>
                            <span class="fw-semibold">{{ $country->provinces->count() }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Ciudades</span>
                            <span class="fw-semibold">{{ $country->provinces->sum('cities_count') }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Creado</span>
                            <span class="fw-semibold">{{ $country->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span class="text-muted">Actualizado</span>
                            <span class="fw-semibold">{{ $country->updated_at->format('d/m/Y H:i') }}</span>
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
                        <a href="{{ route('admin.countries.edit', $country) }}" class="btn btn-dark rounded-pill">
                            <i class="bi bi-pencil me-1"></i> Editar país
                        </a>
                        <form method="POST" action="{{ route('admin.countries.destroy', $country) }}"
                              onsubmit="return confirm('¿Eliminar este país? Se borrarán también sus provincias y ciudades asociadas.');">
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