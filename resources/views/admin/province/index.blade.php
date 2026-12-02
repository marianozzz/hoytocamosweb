@extends('layouts.admin')

@section('title', 'Provincias — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Provincias</h1>
            <p class="text-muted mb-0">Gestiona las provincias de cada país.</p>
        </div>
        <a href="{{ route('admin.provinces.create') }}" class="btn btn-dark rounded-pill">
            <i class="bi bi-plus-lg me-1"></i> Nueva provincia
        </a>
    </div>

    {{-- Mensajes --}}
    @if (session('status'))
        <div class="alert alert-success rounded-3" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
        </div>
    @endif

    {{-- Filtro por país --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.provinces.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="country_id" class="form-label fw-semibold small mb-1">Filtrar por país</label>
                    <select id="country_id" name="country_id" class="form-select form-select-sm">
                        <option value="">Todos los países</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}"
                                {{ request('country_id') == $country->id ? 'selected' : '' }}>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-auto">
                    <button type="submit" class="btn btn-sm btn-dark rounded-pill">
                        <i class="bi bi-funnel me-1"></i> Filtrar
                    </button>
                    @if (request()->filled('country_id'))
                        <a href="{{ route('admin.provinces.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                            Limpiar
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($provinces->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-map fs-1 text-muted"></i>
                    <p class="text-muted mt-3 mb-0">No hay provincias cargadas.</p>
                    <p class="text-muted small">Crea la primera con el botón "Nueva provincia".</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Provincia</th>
                                <th>País</th>
                                <th>Ciudades</th>
                                <th class="text-end pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($provinces as $province)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                 style="width: 40px; height: 40px;">
                                                <i class="bi bi-map text-muted"></i>
                                            </div>
                                            <div class="fw-semibold">{{ $province->name }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.countries.show', $province->country) }}"
                                           class="text-decoration-none">
                                            {{ $province->country->name }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-light text-dark border">
                                            <i class="bi bi-building me-1"></i> {{ $province->cities_count }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.provinces.show', $province) }}"
                                           class="btn btn-sm btn-outline-secondary rounded-pill" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.provinces.edit', $province) }}"
                                           class="btn btn-sm btn-outline-primary rounded-pill" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.provinces.destroy', $province) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('¿Eliminar esta provincia? Se borrarán también sus ciudades asociadas.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                <div class="p-3 border-top">
                    {{ $provinces->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection