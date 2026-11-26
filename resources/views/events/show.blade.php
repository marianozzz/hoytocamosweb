@extends('layouts.app')

@section('title', $event->title . ' — HoyTocamos')

@section('content')
    <div class="container py-5">

        {{-- Volver al calendario --}}
        <a href="{{ route('events.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-4">
            <i class="bi bi-arrow-left me-1"></i> Volver al calendario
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
                    @if ($event->coverUrl())
                        <img src="{{ $event->coverUrl() }}"
                             alt="{{ $event->title }}"
                             class="w-100"
                             style="max-height: 420px; object-fit: cover;">
                    @endif

                    <div class="p-4 p-lg-5">

                        {{-- Badges: tipo y fecha --}}
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @if ($event->eventType)
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: rgba(230,0,126,.1); color: var(--ht-magenta); font-weight: 600; border: 1px solid rgba(230,0,126,.3);">
                                    <i class="bi bi-tag me-1"></i> {{ $event->eventType->name }}
                                </span>
                            @endif

                            <span class="ht-date-badge">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $event->starts_at->translatedFormat('l d \d\e F \d\e Y') }}
                            </span>

                            {{-- Promedio de calificación --}}
                            @if ($averageRating)
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: rgba(255,230,0,.18); color: #b8a400; font-weight: 600;">
                                    <i class="bi bi-star-fill me-1"></i>
                                    {{ $averageRating }} / 5
                                    <span class="fw-normal">({{ $reviewsCount }})</span>
                                </span>
                            @endif
                        </div>

                        {{-- Título --}}
                        <h1 class="display-6 fw-bold mb-3">{{ $event->title }}</h1>

                        {{-- Autor --}}
                        <p class="text-muted small mb-4">
                            Publicado por <strong>{{ $event->user->name }}</strong>
                        </p>

                        {{-- Descripción --}}
                        @if ($event->description)
                            <article class="post-body">
                                {!! nl2br(e($event->description)) !!}
                            </article>
                        @endif

                    </div>
                </div>

                {{-- Reseñas --}}
                <div class="ht-card ht-card-static mt-4">
                    <div class="card-body p-4 p-lg-5">
                        <h4 class="fw-bold mb-4">
                            <i class="bi bi-chat-dots me-2" style="color: var(--ht-magenta);"></i>
                            Reseñas ({{ $reviewsCount }})
                        </h4>

                        {{-- Lista de reseñas --}}
                        @if ($event->approvedReviews->isEmpty())
                            <p class="text-muted small mb-4">Aún no hay reseñas. ¡Sé el primero en opinar!</p>
                        @else
                            <div class="d-flex flex-column gap-3 mb-4">
                                @foreach ($event->approvedReviews as $review)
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
                                    Ya dejaste una reseña en este evento. Puedes eliminarla desde la lista de arriba.
                                </div>
                            @elseif ($event->user_id === auth()->id())
                                <div class="alert alert-info rounded-3 small mb-0">
                                    <i class="bi bi-info-circle me-1"></i>
                                    No puedes reseñar tu propio evento.
                                </div>
                            @else
                                <hr class="my-4">
                                <h6 class="fw-bold mb-3">Deja tu reseña</h6>

                                <form method="POST" action="{{ route('reviews.store', $event) }}">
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
                {{-- Fecha y lugar --}}
                <div class="ht-card ht-card-static mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-geo-alt me-2" style="color: var(--ht-magenta);"></i>
                            Fecha y lugar
                        </h5>

                        <ul class="list-unstyled small mb-0">
                            <li class="mb-3">
                                <span class="text-muted d-block">Inicio</span>
                                <span class="fw-semibold">
                                    {{ $event->starts_at->translatedFormat('l d \d\e F') }}
                                    a las {{ $event->starts_at->format('H:i') }} hs
                                </span>
                            </li>

                            @if ($event->ends_at)
                                <li class="mb-3">
                                    <span class="text-muted d-block">Fin</span>
                                    <span class="fw-semibold">
                                        {{ $event->ends_at->translatedFormat('l d \d\e F') }}
                                        a las {{ $event->ends_at->format('H:i') }} hs
                                    </span>
                                </li>
                            @endif

                            <li class="mb-3">
                                <span class="text-muted d-block">Lugar</span>
                                <span class="fw-semibold">{{ $event->venue?->name ?? 'A confirmar' }}</span>
                            </li>

                            @if ($event->address)
                                <li class="mb-3">
                                    <span class="text-muted d-block">Dirección</span>
                                    <span class="fw-semibold">{{ $event->address }}</span>
                                </li>
                            @endif

                            <li>
                                <span class="text-muted d-block">Ciudad</span>
                                <span class="fw-semibold">{{ $event->city?->name ?? 'A confirmar' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Compartir --}}
                <div class="ht-card ht-card-static mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-share me-1" style="color: var(--ht-cyan);"></i>
                            Compartir
                        </h6>
                        <div class="d-flex gap-2">
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($event->title) }}"
                               target="_blank" rel="noopener"
                               class="btn btn-sm btn-outline-dark rounded-circle">
                                <i class="bi bi-twitter-x"></i>
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                               target="_blank" rel="noopener"
                               class="btn btn-sm btn-outline-dark rounded-circle">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($event->title . ' — ' . request()->url()) }}"
                               target="_blank" rel="noopener"
                               class="btn btn-sm btn-outline-dark rounded-circle">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Volver --}}
                <div class="d-grid">
                    <a href="{{ route('events.index') }}" class="btn btn-ht-primary">
                        <i class="bi bi-calendar-event me-1"></i> Ver más eventos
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

    if (!stars.length) return;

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