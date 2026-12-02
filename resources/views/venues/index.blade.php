@extends('layouts.app')

@section('title', 'Lugares — HoyTocamos')

@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h1 class="display-5 fw-bold mb-1">Lugares</h1>
                <p class="text-muted mb-0">Bares, centros culturales y espacios de la escena.</p>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-calendar-event me-1"></i> Ver calendario
            </a>
        </div>

        @if ($venues->isEmpty())
            <div class="ht-news text-center py-5">
                <i class="bi bi-geo-alt fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-0">Aún no hay lugares cargados.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach ($venues as $venue)
                    <div class="col-md-6 col-lg-4">
                        <article class="ht-card h-100 d-flex flex-column">
                            @if ($venue->coverUrl())
                                <img src="{{ $venue->coverUrl() }}" alt="{{ $venue->name }}"
                                     class="card-img-top"
                                     style="height: 180px; object-fit: cover;">
                            @endif

                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="fw-bold mb-2">{{ $venue->name }}</h5>
                                <p class="ht-venue mb-2">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $venue->address ?? 'Dirección a confirmar' }}
                                    @if ($venue->city)
                                        , {{ $venue->city->name }}
                                    @endif
                                </p>
                                <p class="text-muted small mb-3">
                                    {{ $venue->description ? \Illuminate\Support\Str::limit(strip_tags($venue->description), 120) : 'Sin descripción.' }}
                                </p>

                                <div class="mt-auto">
                                    <a href="{{ route('venues.show', $venue->slug) }}"
                                       class="small fw-semibold text-decoration-none"
                                       style="color: var(--ht-magenta);">
                                        Ver lugar <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $venues->links() }}
            </div>
        @endif
    </div>
@endsection