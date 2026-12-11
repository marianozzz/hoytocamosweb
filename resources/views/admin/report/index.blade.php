@extends('layouts.admin')

@section('title', 'Reportes — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Reportes</h1>
            <p class="text-muted mb-0">Modera el contenido reportado por la comunidad.</p>
        </div>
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

    {{-- Resumen y filtros --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}"
               class="text-decoration-none">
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
            <a href="{{ route('admin.reports.index', ['status' => 'reviewed']) }}"
               class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 {{ $status === 'reviewed' ? 'border-start border-4 border-success' : '' }}">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 48px; height: 48px; background: rgba(25,135,84,.12);">
                            <i class="bi bi-check-circle fs-4 text-success"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">Revisados</p>
                            <h4 class="fw-bold mb-0 text-dark">{{ $reviewedCount }}</h4>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.reports.index', ['status' => 'dismissed']) }}"
               class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 {{ $status === 'dismissed' ? 'border-start border-4 border-secondary' : '' }}">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 48px; height: 48px; background: rgba(108,117,125,.12);">
                            <i class="bi bi-x-circle fs-4 text-secondary"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">Desestimados</p>
                            <h4 class="fw-bold mb-0 text-dark">{{ $dismissedCount }}</h4>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Botón para ver todos --}}
    <div class="mb-3">
        <a href="{{ route('admin.reports.index', ['status' => 'all']) }}"
           class="btn btn-sm {{ $status === 'all' ? 'btn-dark' : 'btn-outline-secondary' }} rounded-pill">
            Ver todos
        </a>
    </div>

    {{-- Listado de reportes --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($reports->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-flag fs-1 text-muted"></i>
                    <p class="text-muted mt-3 mb-0">
                        @if ($status === 'pending')
                            No hay reportes pendientes. ¡Todo en orden!
                        @else
                            No hay reportes con este estado.
                        @endif
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Contenido</th>
                                <th>Motivo</th>
                                <th>Reportado por</th>
                                <th>Estado</th>
                                <th class="text-end pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reports as $report)
                                <tr>
                                    <td class="ps-4">
                                        @if ($report->reportable instanceof \App\Models\WallPost)
                                            <div class="d-flex align-items-start gap-2">
                                                <span class="badge rounded-pill bg-light text-dark border flex-shrink-0">
                                                    <i class="bi bi-chat-square-text me-1"></i> Post
                                                </span>
                                                <div>
                                                    <div class="small">
                                                        {{ \Illuminate\Support\Str::limit($report->reportable->body, 80) }}
                                                    </div>
                                                    <div class="text-muted small">
                                                        Autor: {{ $report->reportable->user?->name ?? 'Usuario eliminado' }}
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif ($report->reportable instanceof \App\Models\WallComment)
                                            <div class="d-flex align-items-start gap-2">
                                                <span class="badge rounded-pill bg-light text-dark border flex-shrink-0">
                                                    <i class="bi bi-chat-dots me-1"></i> Comentario
                                                </span>
                                                <div>
                                                    <div class="small">
                                                        {{ \Illuminate\Support\Str::limit($report->reportable->body, 80) }}
                                                    </div>
                                                    <div class="text-muted small">
                                                        Autor: {{ $report->reportable->user?->name ?? 'Usuario eliminado' }}
                                                        @if ($report->reportable->wallPost)
                                                            · en post de {{ $report->reportable->wallPost->user?->name }}
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted small">
                                                <i class="bi bi-trash me-1"></i> Contenido eliminado
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-light text-dark border">
                                            {{ str_replace('_', ' ', ucfirst($report->reason)) }}
                                        </span>
                                        @if ($report->details)
                                            <div class="text-muted small mt-1">
                                                {{ \Illuminate\Support\Str::limit($report->details, 60) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-muted small">
                                        {{ $report->user?->name ?? 'Usuario eliminado' }}
                                        <div class="text-muted" style="font-size: .7rem;">
                                            {{ $report->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td>
                                        @if ($report->status === 'pending')
                                            <span class="badge rounded-pill bg-warning text-dark">Pendiente</span>
                                        @elseif ($report->status === 'reviewed')
                                            <span class="badge rounded-pill bg-success">Revisado</span>
                                            @if ($report->action_taken === 'content_deleted')
                                                <div class="text-muted small mt-1">
                                                    <i class="bi bi-trash me-1"></i> Contenido eliminado
                                                </div>
                                            @elseif ($report->action_taken === 'author_suspended')
                                                <div class="text-muted small mt-1">
                                                    <i class="bi bi-person-slash me-1"></i> Autor suspendido
                                                </div>
                                            @endif
                                        @else
                                            <span class="badge rounded-pill bg-secondary">Desestimado</span>
                                            @if ($report->action_taken === 'reporter_suspended')
                                                <div class="text-muted small mt-1">
                                                    <i class="bi bi-person-slash me-1"></i> Reporter suspendido
                                                </div>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        @if ($report->status === 'pending')
                                            <div class="d-flex flex-column gap-1 align-items-end">
                                                {{-- Fila 1: revisar + desestimar --}}
                                                <div class="d-flex gap-1">
                                                    <form method="POST" action="{{ route('admin.reports.review', $report) }}"
                                                          class="d-inline"
                                                          onsubmit="return confirm('¿Marcar como revisado sin tomar acción? El contenido seguirá visible.');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill"
                                                                title="Revisado (sin acción)">
                                                            <i class="bi bi-check-lg"></i>
                                                        </button>
                                                    </form>

                                                    <form method="POST" action="{{ route('admin.reports.dismiss', $report) }}"
                                                          class="d-inline"
                                                          onsubmit="return confirm('¿Desestimar este reporte? Se considerará que el contenido es válido.');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill"
                                                                title="Desestimar (falso positivo)">
                                                            <i class="bi bi-x-lg"></i>
                                                        </button>
                                                    </form>
                                                </div>

                                                {{-- Fila 2: eliminar contenido + suspender autor --}}
                                                <div class="d-flex gap-1">
                                                    @if ($report->reportable)
                                                        <form method="POST" action="{{ route('admin.reports.deleteContent', $report) }}"
                                                              class="d-inline"
                                                              onsubmit="return confirm('¿Eliminar el contenido reportado? Esta acción no se puede deshacer.');">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"
                                                                    title="Eliminar contenido">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>

                                                        @if ($report->reportable->user && $report->reportable->user->id !== auth()->id())
                                                            <form method="POST" action="{{ route('admin.reports.suspendAuthor', $report) }}"
                                                                  class="d-inline"
                                                                  onsubmit="return confirm('¿Suspender al autor del contenido? No podrá acceder hasta que lo reactives.');">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" class="btn btn-sm btn-outline-warning rounded-pill"
                                                                        title="Suspender autor">
                                                                    <i class="bi bi-person-slash"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endif

                                                    {{-- Suspender al que reportó (si es falso positivo) --}}
                                                    @if ($report->user && $report->user->id !== auth()->id())
                                                        <form method="POST" action="{{ route('admin.reports.suspendReporter', $report) }}"
                                                              class="d-inline"
                                                              onsubmit="return confirm('¿Suspender al usuario que reportó? Usar solo si el reporte es falso o abusivo.');">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="btn btn-sm btn-outline-dark rounded-pill"
                                                                    title="Suspender al que reportó (falso reporte)">
                                                                <i class="bi bi-flag-fill"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted small">
                                                @if ($report->reviewedBy)
                                                    por {{ $report->reviewedBy->name }}
                                                @endif
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                <div class="p-3 border-top">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection