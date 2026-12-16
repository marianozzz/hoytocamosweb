@extends('layouts.admin')

@section('title', 'Calendario — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Calendario</h1>
            <p class="text-muted mb-0">Gestiona los eventos y modera las propuestas de los usuarios.</p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="btn btn-dark rounded-pill">
            <i class="bi bi-plus-lg me-1"></i> Nuevo evento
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

    {{-- Resumen por estado --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <a href="{{ route('admin.events.index', ['status' => 'pending']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 {{ $status === 'pending' ? 'border-start border-4 border-warning' : '' }}">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 48px; height: 48px; background: rgba(255,230,0,.18);">
                            <i class="bi bi-hourglass-split fs-4" style="color: #b8a400;"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">Pendientes</p>
                            <h4 class="fw-bold mb-0 text-dark">{{ $pendingCount }}</h4>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.events.index', ['status' => 'approved']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 {{ $status === 'approved' ? 'border-start border-4 border-success' : '' }}">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 48px; height: 48px; background: rgba(25,135,84,.12);">
                            <i class="bi bi-check-circle fs-4 text-success"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">Aprobados</p>
                            <h4 class="fw-bold mb-0 text-dark">{{ $approvedCount }}</h4>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.events.index', ['status' => 'rejected']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 {{ $status === 'rejected' ? 'border-start border-4 border-danger' : '' }}">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 48px; height: 48px; background: rgba(220,53,69,.12);">
                            <i class="bi bi-x-circle fs-4 text-danger"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">Rechazados</p>
                            <h4 class="fw-bold mb-0 text-dark">{{ $rejectedCount }}</h4>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Botón para ver todos --}}
    <div class="mb-3">
        <a href="{{ route('admin.events.index', ['status' => 'all']) }}"
           class="btn btn-sm {{ $status === 'all' ? 'btn-dark' : 'btn-outline-secondary' }} rounded-pill">
            Ver todos
        </a>
    </div>

    {{-- Tabla de eventos --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($events->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x fs-1 text-muted"></i>
                    <p class="text-muted mt-3 mb-0">
                        @if ($status === 'pending')
                            No hay eventos pendientes de revisión.
                        @elseif ($status === 'approved')
                            No hay eventos aprobados.
                        @elseif ($status === 'rejected')
                            No hay eventos rechazados.
                        @else
                            Aún no hay eventos creados.
                        @endif
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Evento</th>
                                <th>Fecha</th>
                                <th>Lugar</th>
                                <th>Creado por</th>
                                <th>Estado</th>
                                <th class="text-end pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($events as $event)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            @if ($event->coverUrl())
                                                <img src="{{ $event->coverUrl() }}" alt="{{ $event->title }}"
                                                     class="rounded-3"
                                                     style="width: 48px; height: 48px; object-fit: cover;">
                                            @else
                                                <div class="rounded-3 bg-light d-flex align-items-center justify-content-center"
                                                     style="width: 48px; height: 48px;">
                                                    <i class="bi bi-calendar-event text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold">{{ $event->title }}</div>
                                                <div class="text-muted small">
                                                    @if ($event->eventType)
                                                        {{ $event->eventType->name }}
                                                    @else
                                                        Sin tipo
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $event->starts_at->format('d/m/Y') }}</div>
                                        <div class="text-muted small">{{ $event->starts_at->format('H:i') }} hs</div>
                                    </td>
                                    <td class="text-muted small">
                                        {{ $event->venue?->name ?? 'Sin lugar' }}
                                        @if ($event->city)
                                            <div class="text-muted" style="font-size: .7rem;">
                                                {{ $event->city->name }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-muted small">
                                        {{ $event->user->name ?? 'Usuario eliminado' }}
                                        <div class="text-muted" style="font-size: .7rem;">
                                            {{ $event->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td>
                                        @if ($event->status === 'approved')
                                            <span class="badge rounded-pill bg-success">Aprobado</span>
                                        @elseif ($event->status === 'rejected')
                                            <span class="badge rounded-pill bg-danger">Rechazado</span>
                                        @else
                                            <span class="badge rounded-pill bg-warning text-dark">Pendiente</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        {{-- Acciones de moderación (solo pendientes) --}}
                                        @if ($event->status === 'pending')
                                            <form method="POST" action="{{ route('admin.events.approve', $event) }}"
                                                  class="d-inline"
                                                  onsubmit="return confirm('¿Aprobar este evento? Se mostrará públicamente.');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-success rounded-pill"
                                                        title="Aprobar">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.events.reject', $event) }}"
                                                  class="d-inline"
                                                  onsubmit="return confirm('¿Rechazar este evento? No se mostrará públicamente.');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"
                                                        title="Rechazar">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Ver / Editar / Eliminar --}}
                                        <a href="{{ route('admin.events.show', $event) }}"
                                           class="btn btn-sm btn-outline-secondary rounded-pill" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.events.edit', $event) }}"
                                           class="btn btn-sm btn-outline-primary rounded-pill" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('¿Eliminar este evento? Esta acción no se puede deshacer.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"
                                                    title="Eliminar">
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
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection