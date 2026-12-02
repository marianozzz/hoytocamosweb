@extends('layouts.app')

@section('title', $venue->name . ' — HoyTocamos')

@section('content')
    <div class="container py-5">

        {{-- Volver --}}
        <a href="{{ route('venues.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-4">
            <i class="bi bi-arrow-left me-1"></i> Volver a lugares
        </a>

        <div class="row g-4">
            {{-- Columna principal --}}
            <div class="col-lg-8">
                <div class="ht-card ht-card-static p-0 overflow-hidden">

                    {{-- Portada --}}
                    @if ($venue->coverUrl())
                        <img src="{{ $venue->coverUrl() }}"
                             alt="{{ $venue->name }}"
                             class="w-100"
                             style="max-height: 420px; object-fit: cover;">
                    @endif

                    <div class="p-4 p-lg-5">

                        {{-- Título --}}
                        <h1 class="display-6 fw-bold mb-3">{{ $venue->name }}</h1>

                        {{-- Dirección --}}
                        <p class="ht-venue mb-4">
                            <i class="bi bi-geo-alt me-1"></i>
                            {{ $venue->address ?? 'Dirección a confirmar' }}
                            @if ($venue->city)
                                , {{ $venue->city->name }}
                            @endif
                        </p>

                        {{-- Descripción --}}
                        @if ($venue->description)
                            <article class="post-body">
                                {!! nl2br(e($venue->description)) !!}
                            </article>
                        @endif

                    </div>
                </div>

                {{-- Mapa de ubicación --}}
                @if ($venue->latitude && $venue->longitude)
                    <div class="ht-card ht-card-static mt-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-map me-1" style="color: var(--ht-magenta);"></i>
                                Ubicación
                            </h6>
                            <div class="rounded-3 overflow-hidden">
                                <iframe
                                    src="https://maps.google.com/?q={{ $venue->latitude }},{{ $venue->longitude }}&output=embed"
                                    width="100%"
                                    height="320"
                                    style="border:0; display:block;"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                            @if ($venue->address)
                                <p class="text-muted small mt-2 mb-0">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $venue->address }}@if ($venue->city), {{ $venue->city->name }}@endif
                                </p>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Galería --}}
                @if ($venue->galleryUrls())
                    <div class="ht-card ht-card-static mt-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-images me-1" style="color: var(--ht-cyan);"></i>
                                Galería
                            </h6>
                            <div class="row g-3">
                                @foreach ($venue->galleryUrls() as $url)
                                    <div class="col-md-4">
                                        <img src="{{ $url }}" alt="Imagen de {{ $venue->name }}"
                                             class="img-fluid rounded-3 w-100"
                                             style="height: 160px; object-fit: cover;">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Columna lateral --}}
            <div class="col-lg-4">
                {{-- Redes sociales --}}
                @if ($venue->socialLinks->count() > 0)
                    <div class="ht-card ht-card-static mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-share me-1" style="color: var(--ht-magenta);"></i>
                                Redes sociales
                            </h6>
                            <div class="d-flex flex-column gap-2">
                                @foreach ($venue->socialLinks as $link)
                                    <a href="{{ $link->url }}" target="_blank"
                                       class="d-flex align-items-center gap-2 text-decoration-none text-dark p-2 border rounded-3">
                                        <i class="bi {{ $link->socialPlatform->icon ?? 'bi-share' }} fs-5"></i>
                                        <div class="small text-truncate">
                                            <div class="fw-semibold">{{ $link->socialPlatform->name }}</div>
                                            <div class="text-muted text-truncate">{{ $link->url }}</div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Cómo llegar --}}
                @if ($venue->latitude && $venue->longitude)
                    <div class="ht-card ht-card-static mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-signpost-split me-1" style="color: var(--ht-cyan);"></i>
                                Cómo llegar
                            </h6>
                            <a href="https://www.google.com/maps/dir/?api=1&destination={{ $venue->latitude }},{{ $venue->longitude }}"
                               target="_blank" rel="noopener"
                               class="btn btn-outline-secondary w-100 rounded-pill">
                                <i class="bi bi-geo-alt me-1"></i> Abrir en Google Maps
                            </a>
                        </div>
                    </div>
                @endif

                {{-- Volver --}}
                <div class="d-grid">
                    <a href="{{ route('events.index') }}" class="btn btn-ht-primary">
                        <i class="bi bi-calendar-event me-1"></i> Ver calendario
                    </a>
                </div>
            </div>
        </div>

    </div>
@endsection