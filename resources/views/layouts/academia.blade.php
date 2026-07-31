<!doctype html>
<html lang="es">
<head>
    <title>Academia Triunfadores</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .navbar-brand img { filter: none; }
        .nav-link { font-size: 0.88rem; font-weight: 500; letter-spacing: 0.3px; }
        .nav-link.active { color: #f59e0b !important; }
        .nav-link:hover { color: #fbbf24 !important; }
        .navbar { background: linear-gradient(90deg,#0f172a,#1e293b) !important; border-bottom: 1px solid rgba(255,255,255,0.07); }
        .btn-inscripcion { background: #f59e0b; color: #0f172a; font-weight: 700; border: none; border-radius: 50px; padding: 6px 18px; font-size: 0.82rem; transition: all .2s; }
        .btn-inscripcion:hover { background: #d97706; color: #fff; }
        .cart-btn { position: relative; color: rgba(255,255,255,.75); font-size: 1.25rem; text-decoration: none; transition: color .2s; }
        .cart-btn:hover { color: #f59e0b; }
        .cart-badge { position: absolute; top: -6px; right: -8px; background: #f59e0b; color: #0f172a; font-size: .6rem; font-weight: 800; width: 17px; height: 17px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        footer { background: #0f172a !important; }
        .footer-inner { border-top: 1px solid rgba(255,255,255,0.08) !important; }
        .social-bar { background: #0f172a; border-top: 1px solid rgba(255,255,255,0.07); }
        .social-bar a { color: rgba(255,255,255,0.4); font-size: 1.4rem; margin: 0 10px; transition: color .2s; text-decoration: none; }
        .social-bar a:hover { color: #f59e0b; }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('inicio') }}">
                <img src="{{ asset('images/img/logo.png') }}" alt="Logo" width="75px">
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}" href="{{ route('inicio') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('nosotros') ? 'active' : '' }}" href="{{ route('nosotros') }}">Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('cursos') ? 'active' : '' }}" href="{{ route('cursos') }}">Cursos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('docentes') ? 'active' : '' }}" href="{{ route('docentes') }}">Docentes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('biblioteca') ? 'active' : '' }}" href="{{ route('biblioteca') }}">Biblioteca</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('blog','contacto') ? 'active' : '' }}"
                           href="#" role="button" data-bs-toggle="dropdown">Más</a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="{{ route('blog') }}"><i class="bi bi-journal-text me-2"></i>Blog</a></li>
                            <li><a class="dropdown-item" href="{{ route('contacto') }}"><i class="bi bi-envelope me-2"></i>Contacto</a></li>
                        </ul>
                    </li>

                    {{-- Icono carrito --}}
                    <li class="nav-item ms-lg-2">
                        <a href="{{ route('carrito.index') }}" class="cart-btn d-inline-flex align-items-center">
                            <i class="bi bi-cart3"></i>
                            @php $cantCarrito = count(session('carrito', [])); @endphp
                            @if($cantCarrito > 0)
                                <span class="cart-badge">{{ $cantCarrito }}</span>
                            @endif
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <span class="d-none d-lg-inline text-secondary">|</span>
                    </li>

                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-warning" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
                                @if(Auth::user()->role === 'admin')
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.inscripciones') }}">
                                        <i class="bi bi-people me-2"></i>Ver Inscripciones
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.admins') }}">
                                        <i class="bi bi-shield-lock me-2"></i>Gestionar Admins
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person-gear me-2"></i>Mi perfil
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <div class="social-bar py-3 text-center">
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-youtube"></i></a>
        <a href="#"><i class="bi bi-twitter-x"></i></a>
        <a href="#"><i class="bi bi-tiktok"></i></a>
    </div>

    <footer class="text-white py-4">
        <div class="container footer-inner pt-3">
            <div class="row align-items-center">
                <div class="col-md-4 text-center text-md-start mb-2 mb-md-0">
                    <img src="{{ asset('images/img/logo.png') }}" alt="Logo" width="60" style="opacity:.8">
                </div>
                <div class="col-md-4 text-center">
                    <p class="mb-0 small" style="color:rgba(255,255,255,0.35)">
                        &copy; {{ date('Y') }} Academia Triunfadores — Yoselin Fabiola Flores Quispe
                    </p>
                </div>
                <div class="col-md-4 text-center text-md-end mt-2 mt-md-0">
                    <a href="{{ route('inscripcion') }}" class="btn-inscripcion" style="font-size:.78rem">
                        <i class="bi bi-pencil-square me-1"></i>Inscríbete ahora
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    @stack('scripts')
</body>
</html>
