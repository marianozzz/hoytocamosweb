@extends('layouts.admin')

@section('title', 'Ver provincia — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Detalle de la provincia</h1>
            <p class="text-muted mb-0">Ciudades asociadas a esta provincia.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.provinces.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
            <a href="{{ route('admin.provinces.edit', $province) }}" class="btn btn-dark rounded-pill">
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
                            <i class="bi bi-map fs-2" style="color: var(--ht-magenta);"></i>
                        </div>
                        <div>
                            <h1 class="h3 fw-bold mb-1">{{ $province->name }}</h1>
                            <p class="text-muted small mb-0">
                                <i class="bi bi-globe-americas me-1"></i>
                                {{ $province->country->name }}
                            </p>
                        </div>
                    </div>

                    {{-- Ciudades --}}
                    <hr class="my-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-building me-1" style="color: var(--ht-cyan);"></i>
                            Ciudades ({{ $province->cities->count() }})
                        </h6>
                        <a href="{{ route('admin.cities.create', ['province_id' => $province->id]) }}"
                           class="btn btn-sm btn-outline-secondary rounded-pill">
                            <i class="bi bi-plus-lg me-1"></i> Añadir ciudad
                        </a>
                    </div>

                    @if ($province->cities->isEmpty())
                        <p class="text-muted small mb-0">Esta provincia aún no tiene ciudades cargadas.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Ciudad</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($province->cities as $city)
                                        <tr>
                                            <td class="fw-semibold">{{ $city->name }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.cities.show', $city) }}"
                                                   class="btn btn-sm btn-outline-secondary rounded-pill" title="Ver">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.cities.edit', $city) }}"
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
                            <span class="fw-semibold">#{{ $province->id }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">País</span>
                            <a href="{{ route('admin.countries.show', $province->country) }}"
                               class="fw-semibold text-decoration-none">
                                {{ $province->country->name }}
                            </a>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Ciudades</span>
                            <span class="fw-semibold">{{ $province->cities->count() }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Creado</span>
                            <span class="fw-semibold">{{ $province->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span class="text-muted">Actualizado</span>
                            <span class="fw-semibold">{{ $province->updated_at->format('d/m/Y H:i') }}</span>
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
                        <a href="{{ route('admin.provinces.edit', $province) }}" class="btn btn-dark rounded-pill">
                            <i class="bi bi-pencil me-1"></i> Editar provincia
                        </a>
                        <form method="POST" action="{{ route('admin.provinces.destroy', $province) }}"
                              onsubmit="return confirm('¿Eliminar esta provincia? Se borrarán también sus ciudades asociadas.');">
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