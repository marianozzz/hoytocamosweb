@extends('layouts.admin')

@section('title', 'Ver tipo de entidad — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Detalle del tipo de entidad</h1>
            <p class="text-muted mb-0">Bandas y artistas que usan este tipo.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.entity-types.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
            <a href="{{ route('admin.entity-types.edit', $entityType) }}" class="btn btn-dark rounded-pill">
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
                            <i class="bi bi-diagram-3 fs-2" style="color: var(--ht-magenta);"></i>
                        </div>
                        <div>
                            <h1 class="h3 fw-bold mb-1">{{ $entityType->name }}</h1>
                            <p class="text-muted small mb-0"><code>{{ $entityType->slug }}</code></p>
                        </div>
                    </div>

                    {{-- Bandas / artistas --}}
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-music-note-list me-1" style="color: var(--ht-cyan);"></i>
                        Bandas / artistas ({{ $entityType->bands->count() }})
                    </h6>

                    @if ($entityType->bands->isEmpty())
                        <p class="text-muted small mb-0">Ningún proyecto usa este tipo todavía.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Origen</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($entityType->bands as $band)
                                        <tr>
                                            <td class="fw-semibold">
                                                <a href="{{ route('admin.bands.show', $band) }}"
                                                   class="text-decoration-none text-dark">
                                                    {{ $band->name }}
                                                </a>
                                            </td>
                                            <td class="text-muted small">
                                                {{ $band->city?->name ?? 'Sin definir' }}
                                                @if ($band->province)
                                                    , {{ $band->province->name }}
                                                @endif
                                            </td>
                                            <td>
                                                @if ($band->status === 'approved')
                                                    <span class="badge rounded-pill bg-success">Aprobada</span>
                                                @elseif ($band->status === 'rejected')
                                                    <span class="badge rounded-pill bg-danger">Rechazada</span>
                                                @else
                                                    <span class="badge rounded-pill bg-warning text-dark">Pendiente</span>
                                                @endif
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
                            <span class="fw-semibold">#{{ $entityType->id }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Slug</span>
                            <code>{{ $entityType->slug }}</code>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Bandas / artistas</span>
                            <span class="fw-semibold">{{ $entityType->bands->count() }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Creado</span>
                            <span class="fw-semibold">{{ $entityType->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span class="text-muted">Actualizado</span>
                            <span class="fw-semibold">{{ $entityType->updated_at->format('d/m/Y H:i') }}</span>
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
                        <a href="{{ route('admin.entity-types.edit', $entityType) }}" class="btn btn-dark rounded-pill">
                            <i class="bi bi-pencil me-1"></i> Editar tipo
                        </a>
                        <form method="POST" action="{{ route('admin.entity-types.destroy', $entityType) }}"
                              onsubmit="return confirm('¿Eliminar este tipo de entidad? Se quitará de las bandas que lo tengan.');">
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