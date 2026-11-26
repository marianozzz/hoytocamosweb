@extends('layouts.admin')

@section('title', 'Usuarios — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Usuarios</h1>
            <p class="text-muted mb-0">Gestiona los usuarios de la comunidad.</p>
        </div>
    </div>

    {{-- Mensaje de éxito --}}
    @if (session('status'))
        <div class="alert alert-success rounded-3" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
        </div>
    @endif

    {{-- Mensaje de error --}}
    @if (session('error'))
        <div class="alert alert-danger rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($users->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-people fs-1 text-muted"></i>
                    <p class="text-muted mt-3 mb-0">Aún no hay usuarios registrados.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Usuario</th>
                                <th>Email</th>
                                <th>Ubicación</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Registro</th>
                                <th class="text-end pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            @if ($user->avatarUrl())
                                                <img src="{{ $user->avatarUrl() }}" alt="Avatar"
                                                     class="rounded-circle"
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                                     style="width: 40px; height: 40px; font-size: .85rem;">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div class="fw-semibold">{{ $user->name }}</div>
                                        </div>
                                    </td>
                                    <td class="text-muted small">{{ $user->email }}</td>
                                    <td class="text-muted small">
                                        {{ $user->city?->name ?? 'Sin definir' }}
                                        @if ($user->province)
                                            , {{ $user->province->name }}
                                        @endif
                                    </td>
                                    <td>
                                        @forelse ($user->roles as $role)
                                            @php
                                                $badge = match($role->name) {
                                                    'admin' => 'bg-danger',
                                                    'editor' => 'bg-warning text-dark',
                                                    default => 'bg-secondary',
                                                };
                                            @endphp
                                            <span class="badge rounded-pill {{ $badge }}">{{ $role->name }}</span>
                                        @empty
                                            <span class="text-muted small">Sin rol</span>
                                        @endforelse
                                    </td>
                                    <td>
                                        @if ($user->isSuspended())
                                            <span class="badge rounded-pill bg-danger">
                                                <i class="bi bi-pause-circle me-1"></i> Suspendido
                                            </span>
                                            @if ($user->suspended_at)
                                                <div class="text-muted small mt-1">
                                                    {{ $user->suspended_at->format('d/m/Y') }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="badge rounded-pill bg-success">
                                                <i class="bi bi-check-circle me-1"></i> Activo
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">{{ $user->created_at->format('d/m/Y') }}</td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.users.show', $user) }}"
                                           class="btn btn-sm btn-outline-secondary rounded-pill" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="btn btn-sm btn-outline-primary rounded-pill" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        @if ($user->isSuspended())
                                            <form method="POST" action="{{ route('admin.users.reinstate', $user) }}"
                                                  class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-success rounded-pill"
                                                        title="Reactivar"
                                                        onclick="return confirm('¿Reactivar a este usuario?');">
                                                    <i class="bi bi-play-circle"></i>
                                                </button>
                                            </form>
                                        @else
                                            @if ($user->id !== auth()->id())
                                                <form method="POST" action="{{ route('admin.users.suspend', $user) }}"
                                                      class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-outline-warning rounded-pill"
                                                            title="Suspender"
                                                            onclick="return confirm('¿Suspender a este usuario? No podrá acceder hasta que lo reactives.');">
                                                        <i class="bi bi-pause-circle"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill"
                                                        title="No puedes suspenderte a ti mismo" disabled>
                                                    <i class="bi bi-pause-circle"></i>
                                                </button>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                <div class="p-3 border-top">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection