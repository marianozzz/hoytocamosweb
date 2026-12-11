@extends('layouts.app')

@section('title', $band->name . ' — HoyTocamos')

@section('content')
    <div class="container py-5">

        {{-- Volver --}}
        <a href="{{ route('bands.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-4">
            <i class="bi bi-arrow-left me-1"></i> Volver a bandas
        </a>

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

        <div class="row g-4">
            {{-- Columna principal --}}
            <div class="col-lg-8">
                <div class="ht-card ht-card-static p-0 overflow-hidden">

                    {{-- Portada --}}
                    @if ($band->coverUrl())
                        <img src="{{ $band->coverUrl() }}" alt="{{ $band->name }}"
                             class="w-100"
                             style="max-height: 420px; object-fit: cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center"
                             style="height: 240px; background: linear-gradient(135deg, var(--ht-dark) 0%, var(--ht-dark-2) 100%);">
                            <i class="bi bi-music-note-beamed" style="font-size: 6rem; color: var(--ht-magenta); opacity: .5;"></i>
                        </div>
                    @endif

                    <div class="p-4 p-lg-5">

                        {{-- Badges: tipo, origen, rating --}}
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @if ($band->entityType)
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: rgba(230,0,126,.1); color: var(--ht-magenta); font-weight: 600; border: 1px solid rgba(230,0,126,.3);">
                                    <i class="bi bi-diagram-3 me-1"></i> {{ $band->entityType->name }}
                                </span>
                            @endif

                            @if ($band->city)
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: rgba(0,224,208,.12); color: var(--ht-cyan); font-weight: 600;">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $band->city->name }}@if ($band->province), {{ $band->province->name }}@endif
                                </span>
                            @endif

                            @if ($averageRating)
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: rgba(255,230,0,.18); color: #b8a400; font-weight: 600;">
                                    <i class="bi bi-star-fill me-1"></i>
                                    {{ $averageRating }} / 5
                                    <span class="fw-normal">({{ $reviewsCount }})</span>
                                </span>
                            @endif

                            @if ($band->founded_at)
                                <span class="badge rounded-pill px-3 py-2 bg-light text-dark border">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    Desde {{ $band->founded_at->format('Y') }}
                                </span>
                            @endif
                        </div>

                        {{-- Título --}}
                        <h1 class="display-6 fw-bold mb-2">{{ $band->name }}</h1>

                        {{-- Slug --}}
                        <p class="text-muted small mb-4">
                            <code>{{ $band->slug }}</code>
                        </p>

                        {{-- Bio --}}
                        @if ($band->bio)
                            <article class="post-body">
                                {!! nl2br(e($band->bio)) !!}
                            </article>
                        @else
                            <p class="text-muted fst-italic">Esta banda aún no tiene biografía.</p>
                        @endif

                        {{-- Géneros --}}
                        @if ($band->genres->count() > 0)
                            <hr class="my-4">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-music-note-beamed me-1" style="color: var(--ht-cyan);"></i>
                                Géneros / disciplinas
                            </h6>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($band->genres as $genre)
                                    <span class="badge rounded-pill px-3 py-2"
                                          style="background: rgba(230,0,126,.1); color: var(--ht-magenta); font-weight: 600; border: 1px solid rgba(230,0,126,.3);">
                                        {{ $genre->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                    </div>
                </div>

                {{-- Demos / multimedia --}}
                @if ($band->media->count() > 0)
                    <div class="ht-card ht-card-static mt-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-collection-play me-1" style="color: var(--ht-magenta);"></i>
                                Demos
                            </h6>
                            <div class="d-flex flex-column gap-3">
                                @foreach ($band->media as $media)
                                    <div>
                                        @if ($media->title)
                                            <div class="fw-semibold small mb-1">{{ $media->title }}</div>
                                        @endif

                                        @if ($media->soundCloudEmbed())
                                            {!! $media->soundCloudEmbed() !!}
                                        @elseif ($media->youtubeEmbed())
                                            {!! $media->youtubeEmbed() !!}
                                        @else
                                            <a href="{{ $media->url }}" target="_blank"
                                               class="btn btn-sm btn-outline-secondary rounded-pill">
                                                <i class="bi bi-box-arrow-up-right me-1"></i> Escuchar / Ver
                                            </a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Integrantes --}}
                @if ($band->members->count() > 0)
                    <div class="ht-card ht-card-static mt-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-people me-1" style="color: var(--ht-magenta);"></i>
                                Integrantes
                            </h6>
                            <div class="row g-3">
                                @foreach ($band->members as $member)
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center gap-3 p-2 border rounded-3">
                                            @if ($member->avatarUrl())
                                                <img src="{{ $member->avatarUrl() }}" alt="{{ $member->name }}"
                                                     class="rounded-circle"
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center flex-shrink-0"
                                                     style="width: 40px; height: 40px; font-size: .85rem;">
                                                    {{ strtoupper(substr($member->name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold small">{{ $member->name }}</div>
                                                <div class="text-muted small">{{ $member->pivot->role }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Reseñas --}}
                <div class="ht-card ht-card-static mt-4">
                    <div class="card-body p-4 p-lg-5">
                        <h4 class="fw-bold mb-4">
                            <i class="bi bi-chat-dots me-2" style="color: var(--ht-magenta);"></i>
                            Reseñas ({{ $reviewsCount }})
                        </h4>

                        {{-- Lista de reseñas --}}
                        @if ($band->approvedReviews->isEmpty())
                            <p class="text-muted small mb-4">Aún no hay reseñas. ¡Sé el primero en opinar!</p>
                        @else
                            <div class="d-flex flex-column gap-3 mb-4">
                                @foreach ($band->approvedReviews as $review)
                                    <div class="border rounded-3 p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                                     style="width: 32px; height: 32px; font-size: .75rem;">
                                                    {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="fw-semibold small">{{ $review->user->name }}</div>
                                                    <div class="text-muted small">{{ $review->created_at->diffForHumans() }}</div>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center gap-2">
                                                @if ($review->rating)
                                                    <div class="text-warning">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                        @endfor
                                                    </div>
                                                @endif

                                                @auth
                                                    @if ($review->user_id === auth()->id() || auth()->user()->hasRole('admin'))
                                                        <form method="POST" action="{{ route('reviews.destroy', $review) }}"
                                                              onsubmit="return confirm('¿Eliminar tu reseña?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-link text-danger p-0">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endauth
                                            </div>
                                        </div>

                                        @if ($review->comment)
                                            <p class="mb-0 small">{{ $review->comment }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Formulario de reseña --}}
                        @auth
                            @if ($userReview)
                                <div class="alert alert-info rounded-3 small mb-0">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Ya dejaste una reseña. Puedes eliminarla desde la lista de arriba.
                                </div>
                            @elseif ($band->user_id === auth()->id())
                                <div class="alert alert-info rounded-3 small mb-0">
                                    <i class="bi bi-info-circle me-1"></i>
                                    No puedes reseñar tu propia banda.
                                </div>
                            @else
                                <hr class="my-4">
                                <h6 class="fw-bold mb-3">Deja tu reseña</h6>

                                <form method="POST" action="{{ route('reviews.band.store', $band) }}">
                                    @csrf

                                    {{-- Calificación --}}
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Calificación</label>
                                        <div class="d-flex gap-1" id="rating-stars">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <button type="button" class="btn btn-link p-0 star-btn" data-value="{{ $i }}">
                                                    <i class="bi bi-star fs-4 text-warning"></i>
                                                </button>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="rating" id="rating-input" value="{{ old('rating') }}">
                                        @error('rating')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Comentario --}}
                                    <div class="mb-3">
                                        <label for="comment" class="form-label fw-semibold">Comentario</label>
                                        <textarea id="comment" name="comment" rows="3"
                                                  class="form-control @error('comment') is-invalid @enderror"
                                                  placeholder="Cuenta tu experiencia (opcional)">{{ old('comment') }}</textarea>
                                        @error('comment')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-ht-primary">
                                        <i class="bi bi-send me-1"></i> Enviar reseña
                                    </button>
                                </form>
                            @endif
                        @else
                            <hr class="my-4">
                            <div class="alert alert-light border rounded-3 mb-0 small">
                                <i class="bi bi-lock me-1"></i>
                                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--ht-magenta);">Inicia sesión</a>
                                para dejar tu reseña.
                            </div>
                        @endauth
                    </div>
                </div>
            </div>

            {{-- Columna lateral --}}
            <div class="col-lg-4">
                {{-- Origen --}}
                <div class="ht-card ht-card-static mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-geo-alt me-1" style="color: var(--ht-magenta);"></i>
                            Origen
                        </h6>
                        <ul class="list-unstyled small mb-0">
                            <li class="mb-2">
                                <span class="text-muted d-block">Ciudad</span>
                                <span class="fw-semibold">{{ $band->city?->name ?? 'Sin definir' }}</span>
                            </li>
                            <li class="mb-2">
                                <span class="text-muted d-block">Provincia</span>
                                <span class="fw-semibold">{{ $band->province?->name ?? 'Sin definir' }}</span>
                            </li>
                            <li>
                                <span class="text-muted d-block">País</span>
                                <span class="fw-semibold">{{ $band->country?->name ?? 'Sin definir' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Redes sociales --}}
                @if ($band->socialLinks->count() > 0)
                    <div class="ht-card ht-card-static mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-share me-1" style="color: var(--ht-magenta);"></i>
                                Redes sociales
                            </h6>
                            <div class="d-flex flex-column gap-2">
                                @foreach ($band->socialLinks as $link)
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

                {{-- Volver --}}
                <div class="d-grid">
                    <a href="{{ route('bands.index') }}" class="btn btn-ht-primary">
                        <i class="bi bi-music-note-list me-1"></i> Ver más bandas
                    </a>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const stars = document.querySelectorAll('.star-btn');
    const ratingInput = document.getElementById('rating-input');

    if (!stars.length || !ratingInput) return;

    let currentRating = parseInt(ratingInput.value) || 0;

    function paintStars(value) {
        stars.forEach((btn, index) => {
            const icon = btn.querySelector('i');
            if (index < value) {
                icon.classList.remove('bi-star');
                icon.classList.add('bi-star-fill');
            } else {
                icon.classList.remove('bi-star-fill');
                icon.classList.add('bi-star');
            }
        });
    }

    paintStars(currentRating);

    stars.forEach((btn) => {
        btn.addEventListener('click', () => {
            currentRating = parseInt(btn.dataset.value);
            ratingInput.value = currentRating;
            paintStars(currentRating);
        });

        btn.addEventListener('mouseenter', () => {
            paintStars(parseInt(btn.dataset.value));
        });
    });

    document.getElementById('rating-stars').addEventListener('mouseleave', () => {
        paintStars(currentRating);
    });
});
</script>
@endpush