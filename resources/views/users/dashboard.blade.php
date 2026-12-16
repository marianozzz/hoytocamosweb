@extends('layouts.app')

@section('title', 'Mi panel — HoyTocamos')

@section('content')
    @php
        $user = auth()->user();

        // Contadores de eventos y bandas del usuario
        $eventsCount = \App\Models\Event::where('user_id', $user->id)->count();
        $pendingEvents = \App\Models\Event::where('user_id', $user->id)->where('status', 'pending')->count();

        $bandsCount = \App\Models\Band::where('user_id', $user->id)->count();
        $pendingBands = \App\Models\Band::where('user_id', $user->id)->where('status', 'pending')->count();

        // Próximos eventos propios (cualquier estado)
        $upcomingEvents = \App\Models\Event::where('user_id', $user->id)
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->take(3)
            ->get();

        // Últimos posts publicados del blog
        $latestPosts = \App\Models\Post::where('published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->take(2)
            ->get();
    @endphp

    <div class="container py-4">

        {{-- Hero de bienvenida --}}
        <section class="ht-cta rounded-4 p-4 p-lg-5 mb-5">
            <div class="position-relative" style="z-index: 1;">
                <span class="ht-badge-live mb-3">
                    <span class="dot"></span> Tu panel
                </span>
                <h1 class="display-6 fw-bold mb-3" style="color: #fff;">
                    Hola, {{ $user->name }}.<br>
                    <span style="color: var(--ht-yellow);">Bienvenido</span> a HoyTocamos.
                </h1>
                <p class="mb-4" style="max-width: 560px; color: rgba(255,255,255,.75);">
                    Desde aquí podrás publicar tus fechas, gestionar tus bandas o proyectos
                    artísticos y mantener tu perfil al día.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('user.events.create') }}" class="btn btn-ht-primary">
                        <i class="bi bi-plus-lg me-1"></i> Publicar evento
                    </a>
                    <a href="{{ route('user.bands.create') }}" class="btn btn-ht-primary">
                        <i class="bi bi-plus-lg me-1"></i> Crear banda
                    </a>
                    <a href="{{ route('profile.index') }}" class="btn btn-ht-ghost">
                        <i class="bi bi-person-circle me-1"></i> Ver mi perfil
                    </a>
                </div>
            </div>
        </section>

        {{-- Tres tarjetas superiores --}}
        <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
            {{-- Mis eventos --}}
            <div class="col">
                <a href="{{ route('user.events.index') }}" class="text-decoration-none">
                    <div class="ht-card h-100">
                        <div class="card-body p-4 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                                 style="width: 64px; height: 64px; background: rgba(230,0,126,.1);">
                                <i class="bi bi-calendar-event fs-3" style="color: var(--ht-magenta);"></i>
                            </div>
                            <h5 class="fw-bold mb-2 text-dark">Mis eventos</h5>
                            <p class="text-muted small mb-2">
                                {{ $eventsCount }} {{ $eventsCount === 1 ? 'evento' : 'eventos' }} publicados
                            </p>
                            @if ($pendingEvents > 0)
                                <span class="badge rounded-pill bg-warning text-dark">
                                    {{ $pendingEvents }} en revisión
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>

            {{-- Mis bandas --}}
            <div class="col">
                <a href="{{ route('user.bands.index') }}" class="text-decoration-none">
                    <div class="ht-card h-100">
                        <div class="card-body p-4 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                                 style="width: 64px; height: 64px; background: rgba(0,224,208,.12);">
                                <i class="bi bi-music-note-list fs-3" style="color: var(--ht-cyan);"></i>
                            </div>
                            <h5 class="fw-bold mb-2 text-dark">Mis bandas</h5>
                            <p class="text-muted small mb-2">
                                {{ $bandsCount }} {{ $bandsCount === 1 ? 'banda' : 'bandas' }} en tu cuenta
                            </p>
                            @if ($pendingBands > 0)
                                <span class="badge rounded-pill bg-warning text-dark">
                                    {{ $pendingBands }} en revisión
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>

            {{-- Mi perfil --}}
            <div class="col">
                <a href="{{ route('profile.index') }}" class="text-decoration-none">
                    <div class="ht-card h-100">
                        <div class="card-body p-4 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                                 style="width: 64px; height: 64px; background: rgba(255,230,0,.18);">
                                <i class="bi bi-person-badge fs-3" style="color: #b8a400;"></i>
                            </div>
                            <h5 class="fw-bold mb-2 text-dark">Mi perfil</h5>
                            <p class="text-muted small mb-0">Tu información y gustos musicales</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        {{-- Tarjeta grande: próximos eventos propios --}}
        <div class="ht-card mb-5">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                    <div>
                        <span class="ht-date-badge mb-3">Próximamente</span>
                        <h3 class="fw-bold mt-3 mb-1">Tus próximas fechas</h3>
                        @if ($upcomingEvents->isEmpty())
                            <p class="ht-venue mb-0">📍 Aún no tienes eventos próximos</p>
                        @else
                            <p class="ht-venue mb-0">
                                📍 {{ $upcomingEvents->count() }}
                                {{ $upcomingEvents->count() === 1 ? 'evento próximo' : 'eventos próximos' }}
                            </p>
                        @endif
                    </div>
                    <a href="{{ route('user.events.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                        Ver todos
                    </a>
                </div>

                @if ($upcomingEvents->isEmpty())
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <a href="{{ route('user.events.create') }}" class="btn btn-ht-primary btn-lg">
                            <i class="bi bi-plus-lg"></i> Publicar evento
                        </a>
                        <p class="text-muted small mb-0">
                            Publica tu primera fecha en el calendario.
                        </p>
                    </div>
                @else
                    <div class="d-flex flex-column gap-3 mb-4">
                        @foreach ($upcomingEvents as $event)
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 border rounded-3">
                                <div class="text-truncate me-2">
                                    <div class="fw-semibold">{{ $event->title }}</div>
                                    <div class="text-muted small">
                                        {{ $event->starts_at->translatedFormat('l d M, H:i') }} hs
                                        @if ($event->venue)
                                            · {{ $event->venue->name }}
                                        @endif
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    @if ($event->status === 'approved')
                                        <span class="badge rounded-pill bg-success">Aprobado</span>
                                    @elseif ($event->status === 'rejected')
                                        <span class="badge rounded-pill bg-danger">Rechazado</span>
                                    @else
                                        <span class="badge rounded-pill bg-warning text-dark">En revisión</span>
                                    @endif
                                    <a href="{{ route('user.events.edit', $event) }}"
                                       class="btn btn-sm btn-outline-primary rounded-pill" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <a href="{{ route('user.events.create') }}" class="btn btn-ht-primary">
                        <i class="bi bi-plus-lg me-1"></i> Publicar otro evento
                    </a>
                @endif
            </div>
        </div>

        {{-- Novedades del blog --}}
        <section class="mb-4">
            <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
                <div>
                    <h2 class="ht-section-title h4 mb-0">Novedades de la escena</h2>
                    <p class="text-muted mb-0 mt-3">Esto es lo que está pasando en HoyTocamos.</p>
                </div>
                <a href="{{ route('posts.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                    Ver todas <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            @if ($latestPosts->isEmpty())
                <div class="ht-news">
                    <p class="text-muted mb-0">Aún no hay noticias publicadas.</p>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($latestPosts as $post)
                        <div class="col-md-6">
                            <div class="ht-news h-100">
                                <h6 class="fw-bold mb-1">{{ $post->title }}</h6>
                                <p class="text-muted small mb-2">
                                    {{ $post->published_at?->format('d M Y') }}
                                </p>
                                <p class="mb-2">
                                    {{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body), 120) }}
                                </p>
                                <a href="{{ route('posts.show', $post->slug) }}"
                                   class="small fw-semibold text-decoration-none"
                                   style="color: var(--ht-magenta);">
                                    Leer más <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

    </div>
@endsection