@extends('layouts.admin')

@section('title', 'Países — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Países</h1>
            <p class="text-muted mb-0">Gestiona los países disponibles en el sistema.</p>
        </div>
        <a href="{{ route('admin.countries.create') }}" class="btn btn-dark rounded-pill">
            <i class="bi bi-plus-lg me-1"></i> Nuevo país
        </a>
    </div>

    {{-- Mensaje de éxito --}}
    @if (session('status'))
        <div class="alert alert-success rounded-3" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
        </div>
    @endif

    {{-- Mensaje de error --}}
    @if (session('error'))
        <div class="alert alert-danger rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($countries->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-globe-americas fs-1 text-muted"></i>
                    <p class="text-muted mt-3 mb-0">Aún no hay países cargados.</p>
                    <p class="text-muted small">Crea el primero con el botón "Nuevo país".</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">País</th>
                                <th>Código</th>
                                <th>Provincias</th>
                                <th>Ciudades</th>
                                <th class="text-end pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($countries as $country)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                 style="width: 40px; height: 40px;">
                                                <i class="bi bi-globe-americas text-muted"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $country->name }}</div>
                                                <div class="text-muted small">{{ $country->slug }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($country->code)
                                            <span class="badge rounded-pill bg-light text-dark border">
                                                {{ strtoupper($country->code) }}
                                            </span>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-light text-dark border">
                                            <i class="bi bi-map me-1"></i> {{ $country->provinces_count }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-light text-dark border">
                                            <i class="bi bi-building me-1"></i> {{ $country->cities_count }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.countries.show', $country) }}"
                                           class="btn btn-sm btn-outline-secondary rounded-pill" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.countries.edit', $country) }}"
                                           class="btn btn-sm btn-outline-primary rounded-pill" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.countries.destroy', $country) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('¿Eliminar este país? Se borrarán también sus provincias y ciudades asociadas.');">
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
                    {{ $countries->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection