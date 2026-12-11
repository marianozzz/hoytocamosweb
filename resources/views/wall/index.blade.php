@extends('layouts.app')

@section('title', 'Muro de la comunidad — HoyTocamos')

@section('content')
    <div class="container py-5">

        {{-- Cabecera --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h1 class="display-5 fw-bold mb-1">Muro de la comunidad</h1>
                <p class="text-muted mb-0">Lo que está pasando en la escena, contado por sus protagonistas.</p>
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

        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- Formulario de creación (solo logueados) --}}
                @auth
                    <div class="ht-card ht-card-static mb-4">
                        <div class="card-body p-4">
                            <form method="POST" action="{{ route('wall.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="d-flex align-items-start gap-3 mb-3">
                                    @if (auth()->user()->avatarUrl())
                                        <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}"
                                             class="rounded-circle"
                                             style="width: 44px; height: 44px; object-fit: cover;">
                                    @else
                                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center flex-shrink-0"
                                             style="width: 44px; height: 44px; font-size: .9rem;">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div class="flex-grow-1">
                                        <textarea name="body" rows="3"
                                                  class="form-control @error('body') is-invalid @enderror"
                                                  placeholder="¿Qué está pasando en la escena?"
                                                  required>{{ old('body') }}</textarea>
                                        @error('body')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <label for="image" class="btn btn-sm btn-outline-secondary rounded-pill mb-0">
                                            <i class="bi bi-image me-1"></i> Imagen
                                            <input type="file" id="image" name="image" accept="image/*" class="d-none">
                                        </label>
                                        <span class="text-muted small" id="image-name"></span>

                                        <select name="visibility" class="form-select form-select-sm" style="width: auto;">
                                            <option value="public" {{ old('visibility', 'public') === 'public' ? 'selected' : '' }}>
                                                Público
                                            </option>
                                            <option value="followers" {{ old('visibility') === 'followers' ? 'selected' : '' }}>
                                                Seguidores
                                            </option>
                                            <option value="private" {{ old('visibility') === 'private' ? 'selected' : '' }}>
                                                Solo yo
                                            </option>
                                        </select>
                                    </div>

                                    <button type="submit" class="btn btn-ht-primary btn-sm">
                                        <i class="bi bi-send me-1"></i> Publicar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="alert alert-light border rounded-3 mb-4 text-center">
                        <i class="bi bi-lock me-1"></i>
                        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--ht-magenta);">
                            Inicia sesión
                        </a>
                        para publicar en el muro.
                    </div>
                @endauth

                {{-- Lista de posts --}}
                @if ($posts->isEmpty())
                    <div class="ht-news text-center py-5">
                        <i class="bi bi-chat-square-text fs-1 text-muted"></i>
                        <p class="text-muted mt-3 mb-0">Aún no hay publicaciones en el muro.</p>
                        @auth
                            <p class="text-muted small">¡Sé el primero en publicar algo!</p>
                        @endauth
                    </div>
                @else
                    <div class="d-flex flex-column gap-4">
                        @foreach ($posts as $post)
                            <article class="ht-card ht-card-static">
                                <div class="card-body p-4">

                                    {{-- Autor del post --}}
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        @if ($post->user->avatarUrl())
                                            <a href="{{ route('users.public.show', $post->user) }}">
                                                <img src="{{ $post->user->avatarUrl() }}" alt="{{ $post->user->name }}"
                                                     class="rounded-circle"
                                                     style="width: 44px; height: 44px; object-fit: cover;">
                                            </a>
                                        @else
                                            <a href="{{ route('users.public.show', $post->user) }}"
                                               class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center text-decoration-none"
                                               style="width: 44px; height: 44px; font-size: .9rem;">
                                                {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                            </a>
                                        @endif
                                        <div class="flex-grow-1">
                                            <a href="{{ route('users.public.show', $post->user) }}"
                                               class="fw-semibold text-decoration-none text-dark d-block">
                                                {{ $post->user->name }}
                                            </a>
                                            <div class="text-muted small">
                                                {{ $post->created_at->diffForHumans() }}
                                                @if ($post->visibility !== 'public')
                                                    · <i class="bi bi-lock-fill"></i>
                                                    {{ $post->visibility === 'followers' ? 'Seguidores' : 'Solo yo' }}
                                                @endif
                                            </div>
                                        </div>

                                        @auth
                                            @if ($post->user_id === auth()->id())
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-link text-muted" type="button"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('wall.edit', $post) }}">
                                                                <i class="bi bi-pencil me-1"></i> Editar
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <form method="POST" action="{{ route('wall.destroy', $post) }}"
                                                                  onsubmit="return confirm('¿Eliminar esta publicación?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger">
                                                                    <i class="bi bi-trash me-1"></i> Eliminar
                                                                </button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            @endif
                                        @endauth
                                    </div>

                                    {{-- Cuerpo --}}
                                    <p class="mb-3" style="white-space: pre-line;">{{ $post->body }}</p>

                                    {{-- Imagen --}}
                                    @if ($post->imageUrl())
                                        <div class="mb-3">
                                            <img src="{{ $post->imageUrl() }}" alt="Imagen del post"
                                                 class="img-fluid rounded-3 w-100"
                                                 style="max-height: 400px; object-fit: cover;">
                                        </div>
                                    @endif

                                    {{-- Footer con acciones --}}
                                    <div class="d-flex align-items-center gap-3 pt-3 border-top">
                                        <button type="button" class="btn btn-sm btn-link text-decoration-none text-muted p-0"
                                                data-bs-toggle="collapse" data-bs-target="#reply-{{ $post->id }}">
                                            <i class="bi bi-chat-dots me-1"></i>
                                            Responder ({{ $post->comments->count() }})
                                        </button>

                                        {{-- Votos --}}
                                        @auth
                                            @php
                                                $userVote = $post->voteBy(auth()->id());
                                            @endphp
                                            <div class="d-flex align-items-center gap-1">
                                                <form method="POST" action="{{ route('votes.store') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="votable_type" value="post">
                                                    <input type="hidden" name="votable_id" value="{{ $post->id }}">
                                                    <input type="hidden" name="value" value="1">
                                                    <button type="submit"
                                                            class="btn btn-sm btn-link text-decoration-none p-0 {{ $userVote === 1 ? 'text-success' : 'text-muted' }}"
                                                            title="Voto positivo">
                                                        <i class="bi bi-hand-thumbs-up{{ $userVote === 1 ? '-fill' : '' }}"></i>
                                                    </button>
                                                </form>

                                                <span class="text-muted small fw-semibold">{{ $post->votesSum() }}</span>

                                                <form method="POST" action="{{ route('votes.store') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="votable_type" value="post">
                                                    <input type="hidden" name="votable_id" value="{{ $post->id }}">
                                                    <input type="hidden" name="value" value="-1">
                                                    <button type="submit"
                                                            class="btn btn-sm btn-link text-decoration-none p-0 {{ $userVote === -1 ? 'text-danger' : 'text-muted' }}"
                                                            title="Voto negativo">
                                                        <i class="bi bi-hand-thumbs-down{{ $userVote === -1 ? '-fill' : '' }}"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-muted small">
                                                <i class="bi bi-hand-thumbs-up me-1"></i> {{ $post->votesSum() }}
                                            </span>
                                        @endauth

                                        {{-- Reportar --}}
                                        @auth
                                            @if ($post->user_id !== auth()->id())
                                                @if ($post->hasReportedBy(auth()->id()))
                                                    <span class="text-muted small ms-auto">
                                                        <i class="bi bi-flag-fill me-1"></i> Reportado
                                                    </span>
                                                @else
                                                    <button type="button"
                                                            class="btn btn-sm btn-link text-decoration-none text-muted p-0 ms-auto"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#reportModal"
                                                            data-reportable-type="post"
                                                            data-reportable-id="{{ $post->id }}">
                                                        <i class="bi bi-flag me-1"></i> Reportar
                                                    </button>
                                                @endif
                                            @endif
                                        @endauth
                                    </div>

                                    {{-- Comentarios y formulario de respuesta --}}
                                    <div class="collapse mt-3" id="reply-{{ $post->id }}">

                                        {{-- Lista de comentarios --}}
                                        @if ($post->comments->count() > 0)
                                            <div class="d-flex flex-column gap-3 mb-3">
                                                @foreach ($post->comments as $comment)
                                                    @include('wall.partials.comment', ['comment' => $comment, 'post' => $post])
                                                @endforeach
                                            </div>
                                        @endif

                                        {{-- Formulario para comentar --}}
                                        @auth
                                            <form method="POST" action="{{ route('wall.comments.store', $post) }}">
                                                @csrf
                                                <div class="d-flex align-items-start gap-2">
                                                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center flex-shrink-0"
                                                         style="width: 32px; height: 32px; font-size: .75rem;">
                                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <textarea name="body" rows="2"
                                                                  class="form-control form-control-sm @error('body') is-invalid @enderror"
                                                                  placeholder="Escribe un comentario..."
                                                                  required></textarea>
                                                        @error('body')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <button type="submit" class="btn btn-sm btn-ht-primary">
                                                        <i class="bi bi-send"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        @else
                                            <div class="alert alert-light border rounded-3 small mb-0">
                                                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--ht-magenta);">
                                                    Inicia sesión
                                                </a>
                                                para comentar.
                                            </div>
                                        @endauth
                                    </div>

                                </div>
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

    {{-- Modal de reporte (único, reutilizable) --}}
    @auth
        <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <form method="POST" action="{{ route('reports.store') }}">
                        @csrf
                        <input type="hidden" name="reportable_type" id="reportable_type">
                        <input type="hidden" name="reportable_id" id="reportable_id">

                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold" id="reportModalLabel">
                                <i class="bi bi-flag me-2" style="color: var(--ht-magenta);"></i>
                                Reportar contenido
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>

                        <div class="modal-body">
                            <p class="text-muted small mb-3">
                                Cuéntanos qué está mal con este contenido. El equipo de moderación lo revisará.
                            </p>

                            {{-- Motivo --}}
                            <div class="mb-3">
                                <label for="reason" class="form-label fw-semibold">Motivo</label>
                                <select id="reason" name="reason" class="form-select" required>
                                    <option value="">Selecciona un motivo</option>
                                    <option value="spam">Spam</option>
                                    <option value="acoso">Acoso o hostigamiento</option>
                                    <option value="contenido_inapropiado">Contenido inapropiado</option>
                                    <option value="informacion_falsa">Información falsa</option>
                                    <option value="otro">Otro</option>
                                </select>
                            </div>

                            {{-- Detalles --}}
                            <div class="mb-0">
                                <label for="details" class="form-label fw-semibold">Detalles (opcional)</label>
                                <textarea id="details" name="details" rows="3"
                                          class="form-control"
                                          maxlength="1000"
                                          placeholder="Explica brevemente qué pasó..."></textarea>
                                <div class="form-text">Máximo 1000 caracteres.</div>
                            </div>
                        </div>

                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-ht-primary">
                                <i class="bi bi-send me-1"></i> Enviar reporte
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endauth
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Mostrar el nombre del archivo seleccionado
    const imageInput = document.getElementById('image');
    const imageName = document.getElementById('image-name');

    if (imageInput) {
        imageInput.addEventListener('change', function () {
            imageName.textContent = this.files[0] ? this.files[0].name : '';
        });
    }

    // Rellenar el modal de reporte con el tipo e ID del contenido
    const reportModal = document.getElementById('reportModal');
    if (reportModal) {
        reportModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            document.getElementById('reportable_type').value = button.getAttribute('data-reportable-type');
            document.getElementById('reportable_id').value = button.getAttribute('data-reportable-id');

            // Limpiar el formulario al abrir
            document.getElementById('reason').value = '';
            document.getElementById('details').value = '';
        });
    }
});
</script>
@endpush