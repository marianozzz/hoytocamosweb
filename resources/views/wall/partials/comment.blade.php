<div class="d-flex align-items-start gap-2">
    @if ($comment->user->avatarUrl())
        <a href="{{ route('users.public.show', $comment->user) }}" class="flex-shrink-0">
            <img src="{{ $comment->user->avatarUrl() }}" alt="{{ $comment->user->name }}"
                 class="rounded-circle"
                 style="width: 32px; height: 32px; object-fit: cover;">
        </a>
    @else
        <a href="{{ route('users.public.show', $comment->user) }}"
           class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center flex-shrink-0 text-decoration-none"
           style="width: 32px; height: 32px; font-size: .75rem;">
            {{ strtoupper(substr($comment->user->name, 0, 1)) }}
        </a>
    @endif

    <div class="flex-grow-1">
        <div class="bg-light rounded-3 px-3 py-2">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <a href="{{ route('users.public.show', $comment->user) }}"
                       class="fw-semibold small text-decoration-none text-dark">
                        {{ $comment->user->name }}
                    </a>
                    <span class="text-muted small ms-2">{{ $comment->created_at->diffForHumans() }}</span>
                </div>

                @auth
                    @if ($comment->user_id === auth()->id() || auth()->user()->hasRole('admin'))
                        <form method="POST" action="{{ route('wall.comments.destroy', $comment) }}"
                              onsubmit="return confirm('¿Eliminar este comentario?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    @endif
                @endauth
            </div>
            <p class="mb-0 small" style="white-space: pre-line;">{{ $comment->body }}</p>
        </div>

        {{-- Acciones del comentario --}}
        <div class="d-flex align-items-center gap-3 mt-1 flex-wrap">
            {{-- Votos --}}
            @auth
                @php
                    $commentUserVote = $comment->voteBy(auth()->id());
                @endphp
                <div class="d-flex align-items-center gap-1">
                    <form method="POST" action="{{ route('votes.store') }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="votable_type" value="comment">
                        <input type="hidden" name="votable_id" value="{{ $comment->id }}">
                        <input type="hidden" name="value" value="1">
                        <button type="submit"
                                class="btn btn-sm btn-link text-decoration-none p-0 {{ $commentUserVote === 1 ? 'text-success' : 'text-muted' }}"
                                title="Voto positivo">
                            <i class="bi bi-hand-thumbs-up{{ $commentUserVote === 1 ? '-fill' : '' }}"></i>
                        </button>
                    </form>

                    <span class="text-muted small fw-semibold">{{ $comment->votesSum() }}</span>

                    <form method="POST" action="{{ route('votes.store') }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="votable_type" value="comment">
                        <input type="hidden" name="votable_id" value="{{ $comment->id }}">
                        <input type="hidden" name="value" value="-1">
                        <button type="submit"
                                class="btn btn-sm btn-link text-decoration-none p-0 {{ $commentUserVote === -1 ? 'text-danger' : 'text-muted' }}"
                                title="Voto negativo">
                            <i class="bi bi-hand-thumbs-down{{ $commentUserVote === -1 ? '-fill' : '' }}"></i>
                        </button>
                    </form>
                </div>
            @else
                <span class="text-muted small">
                    <i class="bi bi-hand-thumbs-up me-1"></i> {{ $comment->votesSum() }}
                </span>
            @endauth

            {{-- Responder --}}
            @auth
                <button type="button" class="btn btn-sm btn-link text-muted text-decoration-none p-0 small"
                        data-bs-toggle="collapse" data-bs-target="#reply-to-{{ $comment->id }}">
                    Responder
                </button>
            @endauth

            {{-- Reportar --}}
            @auth
                @if ($comment->user_id !== auth()->id())
                    @if ($comment->hasReportedBy(auth()->id()))
                        <span class="text-muted small">
                            <i class="bi bi-flag-fill me-1"></i> Reportado
                        </span>
                    @else
                        <button type="button"
                                class="btn btn-sm btn-link text-decoration-none text-muted p-0 small"
                                data-bs-toggle="modal"
                                data-bs-target="#reportModal"
                                data-reportable-type="comment"
                                data-reportable-id="{{ $comment->id }}">
                            <i class="bi bi-flag me-1"></i> Reportar
                        </button>
                    @endif
                @endif
            @endauth
        </div>

        {{-- Formulario de respuesta (oculto) --}}
        @auth
            <div class="collapse mt-2" id="reply-to-{{ $comment->id }}">
                <form method="POST" action="{{ route('wall.comments.store', $post) }}">
                    @csrf
                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                    <div class="d-flex align-items-start gap-2">
                        <textarea name="body" rows="1"
                                  class="form-control form-control-sm"
                                  placeholder="Responde a {{ $comment->user->name }}..."
                                  required></textarea>
                        <button type="submit" class="btn btn-sm btn-ht-primary">
                            <i class="bi bi-send"></i>
                        </button>
                    </div>
                </form>
            </div>
        @endauth

        {{-- Respuestas anidadas --}}
        @if ($comment->replies->count() > 0)
            <div class="mt-2 ps-3 border-start d-flex flex-column gap-2">
                @foreach ($comment->replies as $reply)
                    @include('wall.partials.comment', ['comment' => $reply, 'post' => $post])
                @endforeach
            </div>
        @endif
    </div>
</div>