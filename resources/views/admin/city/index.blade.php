@extends('layouts.admin')

@section('title', 'Ciudades — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Ciudades</h1>
            <p class="text-muted mb-0">Gestiona las ciudades de cada provincia.</p>
        </div>
        <a href="{{ route('admin.cities.create') }}" class="btn btn-dark rounded-pill">
            <i class="bi bi-plus-lg me-1"></i> Nueva ciudad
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

    {{-- Filtros --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.cities.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="country_id" class="form-label fw-semibold small mb-1">País</label>
                    <select id="country_id" name="country_id" class="form-select form-select-sm"
                            onchange="this.form.submit()">
                        <option value="">Todos los países</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}"
                                {{ request('country_id') == $country->id ? 'selected' : '' }}>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="province_id" class="form-label fw-semibold small mb-1">Provincia</label>
                    <select id="province_id" name="province_id" class="form-select form-select-sm"
                            onchange="this.form.submit()">
                        <option value="">Todas las provincias</option>
                        @foreach ($provinces as $province)
                            <option value="{{ $province->id }}"
                                {{ request('province_id') == $province->id ? 'selected' : '' }}>
                                {{ $province->name }}@if ($province->country) — {{ $province->country->name }}@endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-auto">
                    <a href="{{ route('admin.cities.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                        <i class="bi bi-x-lg me-1"></i> Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($cities->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-building fs-1 text-muted"></i>
                    <p class="text-muted mt-3 mb-0">No hay ciudades cargadas.</p>
                    <p class="text-muted small">Crea la primera con el botón "Nueva ciudad".</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Ciudad</th>
                                <th>Provincia</th>
                                <th>País</th>
                                <th class="text-end pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cities as $city)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                 style="width: 40px; height: 40px;">
                                                <i class="bi bi-building text-muted"></i>
                                            </div>
                                            <div class="fw-semibold">{{ $city->name }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.provinces.show', $city->province) }}"
                                           class="text-decoration-none">
                                            {{ $city->province->name }}
                                        </a>
                                    </td>
                                    <td class="text-muted small">
                                        {{ $city->province->country?->name ?? '—' }}
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.cities.show', $city) }}"
                                           class="btn btn-sm btn-outline-secondary rounded-pill" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.cities.edit', $city) }}"
                                           class="btn btn-sm btn-outline-primary rounded-pill" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.cities.destroy', $city) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('¿Eliminar esta ciudad?');">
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
                    {{ $cities->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection