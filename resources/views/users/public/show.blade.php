@extends('layouts.app')

@section('title', $user->name . ' — HoyTocamos')

@section('content')
    <div class="container py-5">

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

        {{-- Cabecera del perfil --}}
        <section class="ht-cta rounded-4 p-4 p-lg-5 mb-5 position-relative">
            <div class="row align-items-center position-relative" style="z-index: 1;">
                <div class="col-md-3 text-center text-md-start mb-3 mb-md-0">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center overflow-hidden"
                         style="width: 100px; height: 100px; background: var(--ht-magenta); color: #fff; font-size: 2.5rem; font-weight: 700; border: 4px solid rgba(255,255,255,.2);">
                        @if ($user->avatarUrl())
                            <img src="{{ $user->avatarUrl() }}" alt="Avatar de {{ $user->name }}"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                </div>
                <div class="col-md-9 text-center text-md-start">
                    <span class="ht-badge-live mb-2">
                        <span class="dot"></span> Miembro
                    </span>
                    <h1 class="display-6 fw-bold mb-1" style="color: #fff;">
                        {{ $user->name }}
                    </h1>
                    <p class="mb-2" style="color: rgba(255,255,255,.7);">
                        Miembro desde {{ $user->created_at->format('M Y') }}
                    </p>

                    {{-- Badges de estatus --}}
                    <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-md-start mt-3">
                        <span class="badge rounded-pill px-3 py-2" style="background: var(--ht-dark); color: var(--ht-yellow);">
                            <i class="bi bi-star-fill me-1"></i> Full User
                        </span>
                        <span class="badge rounded-pill px-3 py-2" style="background: rgba(255,255,255,.1); color: #fff;">
                            <i class="bi bi-heart-fill me-1" style="color: var(--ht-magenta);"></i>
                            {{ $user->karma }} Karma
                        </span>
                        <span class="badge rounded-pill px-3 py-2" style="background: rgba(255,255,255,.1); color: #fff;">
                            <i class="bi bi-people-fill me-1" style="color: var(--ht-cyan);"></i>
                            {{ $followersCount }} Seguidores
                        </span>
                        <span class="badge rounded-pill px-3 py-2" style="background: rgba(255,255,255,.1); color: #fff;">
                            <i class="bi bi-person-check-fill me-1" style="color: var(--ht-yellow);"></i>
                            {{ $followingCount }} Siguiendo
                        </span>
                    </div>

                    {{-- Tags musicales --}}
                    <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-md-start mt-3">
                        @forelse ($user->genres as $genre)
                            <span class="badge rounded-pill px-3 py-2" style="background: rgba(230,0,126,.2); color: #fff; border: 1px solid rgba(230,0,126,.5);">
                                <i class="bi bi-music-note me-1"></i> {{ $genre->name }}
                            </span>
                        @empty
                            <span class="small" style="color: rgba(255,255,255,.5);">Sin géneros musicales definidos.</span>
                        @endforelse
                    </div>

                    {{-- Botón de seguir/dejar de seguir --}}
                    @auth
                        @if (auth()->id() !== $user->id)
                            <div class="mt-4">
                                @if ($isFollowing)
                                    <form method="POST" action="{{ route('follows.destroy', $user) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ht-ghost btn-sm">
                                            <i class="bi bi-person-dash me-1"></i> Dejar de seguir
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('follows.store', $user) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-ht-primary btn-sm">
                                            <i class="bi bi-person-plus me-1"></i> Seguir
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </section>

        <div class="row g-4">
            {{-- Columna izquierda: Información --}}
            <div class="col-lg-4">
                <div class="ht-card ht-card-static h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-person-vcard me-2" style="color: var(--ht-magenta);"></i>
                            Información
                        </h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3 d-flex align-items-center gap-2">
                                <i class="bi bi-calendar-check text-muted"></i>
                                <span>Miembro desde {{ $user->created_at->format('M Y') }}</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-geo-alt text-muted"></i>
                                @if ($user->city || $user->province || $user->country)
                                    <span>
                                        @if ($user->city){{ $user->city->name }}@endif
                                        @if ($user->province){{ $user->city ? ', ' : '' }}{{ $user->province->name }}@endif
                                        @if ($user->country){{ ($user->city || $user->province) ? ', ' : '' }}{{ $user->country->name }}@endif
                                    </span>
                                @else
                                    <span class="text-muted fst-italic">Ubicación no definida</span>
                                @endif
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Columna derecha: Posts del usuario --}}
            <div class="col-lg-8">
                <div class="ht-card ht-card-static">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-chat-square-text me-2" style="color: var(--ht-cyan);"></i>
                            Publicaciones
                        </h5>

                        @if ($posts->isEmpty())
                            <div class="text-center py-4">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    @if (auth()->check() && auth()->id() === $user->id)
                                        Aún no has publicado nada.
                                    @else
                                        Este usuario aún no tiene publicaciones visibles.
                                    @endif
                                </p>
                            </div>
                        @else
                            <div class="d-flex flex-column gap-3">
                                @foreach ($posts as $post)
                                    <article class="border rounded-3 p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="text-muted small">
                                                {{ $post->created_at->diffForHumans() }}
                                                @if ($post->visibility !== 'public')
                                                    · <i class="bi bi-lock-fill"></i>
                                                    {{ $post->visibility === 'followers' ? 'Seguidores' : 'Solo yo' }}
                                                @endif
                                            </div>
                                            <span class="badge rounded-pill bg-light text-dark border">
                                                <i class="bi bi-hand-thumbs-up me-1"></i> {{ $post->votesSum() }}
                                            </span>
                                        </div>

                                        <p class="mb-2" style="white-space: pre-line;">{{ $post->body }}</p>

                                        @if ($post->imageUrl())
                                            <img src="{{ $post->imageUrl() }}" alt="Imagen del post"
                                                 class="img-fluid rounded-3 w-100 mb-2"
                                                 style="max-height: 300px; object-fit: cover;">
                                        @endif

                                        @auth
                                            @if ($post->user_id === auth()->id())
                                                <div class="d-flex gap-2 mt-2">
                                                    <a href="{{ route('wall.edit', $post) }}"
                                                       class="btn btn-sm btn-outline-secondary rounded-pill">
                                                        <i class="bi bi-pencil me-1"></i> Editar
                                                    </a>
                                                    <form method="POST" action="{{ route('wall.destroy', $post) }}"
                                                          onsubmit="return confirm('¿Eliminar esta publicación?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                            <i class="bi bi-trash me-1"></i> Eliminar
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        @endauth
                                    </article>
                                @endforeach
                            </div>

                            {{-- Paginación --}}
                            <div class="mt-4 d-flex justify-content-center">
                                {{ $posts->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection