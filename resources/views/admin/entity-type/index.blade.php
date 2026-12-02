@extends('layouts.admin')

@section('title', 'Tipos de entidad — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Tipos de entidad</h1>
            <p class="text-muted mb-0">Clasifica bandas, artistas, pintores y otros proyectos.</p>
        </div>
        <a href="{{ route('admin.entity-types.create') }}" class="btn btn-dark rounded-pill">
            <i class="bi bi-plus-lg me-1"></i> Nuevo tipo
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

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($entityTypes->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-diagram-3 fs-1 text-muted"></i>
                    <p class="text-muted mt-3 mb-0">No hay tipos de entidad cargados.</p>
                    <p class="text-muted small">Crea el primero con el botón "Nuevo tipo".</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Tipo</th>
                                <th>Slug</th>
                                <th>Bandas / artistas</th>
                                <th class="text-end pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($entityTypes as $entityType)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                 style="width: 40px; height: 40px;">
                                                <i class="bi bi-diagram-3 text-muted"></i>
                                            </div>
                                            <div class="fw-semibold">{{ $entityType->name }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <code class="text-muted small">{{ $entityType->slug }}</code>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-light text-dark border">
                                            <i class="bi bi-music-note-list me-1"></i> {{ $entityType->bands_count }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.entity-types.show', $entityType) }}"
                                           class="btn btn-sm btn-outline-secondary rounded-pill" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.entity-types.edit', $entityType) }}"
                                           class="btn btn-sm btn-outline-primary rounded-pill" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.entity-types.destroy', $entityType) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('¿Eliminar este tipo de entidad? Se quitará de las bandas que lo tengan.');">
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
                    {{ $entityTypes->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection