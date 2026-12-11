<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'HoyTocamos')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: var(--ht-dark);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}" style="letter-spacing: .02em;">
                Hoy<span style="color: var(--ht-magenta);">Tocamos</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav"
                    aria-expanded="false" aria-label="Alternar navegación">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                {{-- Navegación principal --}}
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('events.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('events.index') }}">
                            Eventos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('venues.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('venues.index') }}">
                            Lugares
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('bands.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('bands.index') }}">
                            Bandas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('wall.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('wall.index') }}">
                            Muro
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('posts.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('posts.index') }}">
                            Noticias
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        {{-- Botón rápido de panel --}}
                        <a href="{{ route('dashboard') }}" class="btn btn-ht-primary btn-sm d-none d-lg-inline-flex">
                            <i class="bi bi-speedometer2 me-1"></i> Mi panel
                        </a>

                        {{-- Dropdown de usuario --}}
                        <div class="dropdown">
                            <button class="btn btn-ht-ghost btn-sm d-flex align-items-center gap-2"
                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                @if (auth()->user()->avatarUrl())
                                    <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}"
                                         class="rounded-circle"
                                         style="width: 28px; height: 28px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                         style="width: 28px; height: 28px; font-size: .7rem;">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                @endif
                                <span class="d-none d-lg-inline small">{{ auth()->user()->name }}</span>
                                <i class="bi bi-chevron-down small"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                <li class="px-3 py-2 border-bottom">
                                    <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                                    <div class="text-muted small">{{ auth()->user()->email }}</div>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                                       href="{{ route('profile.index') }}">
                                        <i class="bi bi-person-circle"></i> Mi perfil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                                       href="{{ route('users.public.show', auth()->user()) }}">
                                        <i class="bi bi-eye"></i> Ver perfil público
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                                       href="{{ route('dashboard') }}">
                                        <i class="bi bi-speedometer2"></i> Mi panel
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger">
                                            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-ht-ghost btn-sm">
                                Iniciar sesión
                            </a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-ht-primary btn-sm">
                                Registrarse
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Contenido --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="py-4 mt-auto" style="background: var(--ht-dark); color: rgba(255,255,255,.6);">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-6">
                    <span class="fw-bold" style="color: #fff;">
                        Hoy<span style="color: var(--ht-magenta);">Tocamos</span>
                    </span>
                    <p class="small mb-0 mt-2" style="max-width: 380px;">
                        El calendario de la escena under. Descubre qué bandas tocan hoy, encuentra nuevos lugares y no te pierdas ningún evento.
                    </p>
                </div>
                <div class="col-md-3">
                    <div class="text-uppercase small fw-bold mb-2" style="letter-spacing: .08em; color: rgba(255,255,255,.4);">
                        Explorar
                    </div>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-1"><a href="{{ route('events.index') }}" class="text-decoration-none" style="color: rgba(255,255,255,.6);">Eventos</a></li>
                        <li class="mb-1"><a href="{{ route('venues.index') }}" class="text-decoration-none" style="color: rgba(255,255,255,.6);">Lugares</a></li>
                        <li class="mb-1"><a href="{{ route('bands.index') }}" class="text-decoration-none" style="color: rgba(255,255,255,.6);">Bandas</a></li>
                        <li class="mb-1"><a href="{{ route('wall.index') }}" class="text-decoration-none" style="color: rgba(255,255,255,.6);">Muro</a></li>
                        <li><a href="{{ route('posts.index') }}" class="text-decoration-none" style="color: rgba(255,255,255,.6);">Noticias</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <div class="text-uppercase small fw-bold mb-2" style="letter-spacing: .08em; color: rgba(255,255,255,.4);">
                        Comunidad
                    </div>
                    <ul class="list-unstyled small mb-0">
                        @auth
                            <li class="mb-1"><a href="{{ route('dashboard') }}" class="text-decoration-none" style="color: rgba(255,255,255,.6);">Mi panel</a></li>
                            <li class="mb-1"><a href="{{ route('profile.index') }}" class="text-decoration-none" style="color: rgba(255,255,255,.6);">Mi perfil</a></li>
                            <li><a href="{{ route('users.public.show', auth()->user()) }}" class="text-decoration-none" style="color: rgba(255,255,255,.6);">Perfil público</a></li>
                        @else
                            <li class="mb-1"><a href="{{ route('register') }}" class="text-decoration-none" style="color: rgba(255,255,255,.6);">Crear cuenta</a></li>
                            <li><a href="{{ route('login') }}" class="text-decoration-none" style="color: rgba(255,255,255,.6);">Iniciar sesión</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,.1);" class="my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between gap-2 small">
                <span>&copy; {{ date('Y') }} HoyTocamos</span>
                <span>Hecho para la escena under.</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>