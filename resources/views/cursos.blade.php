@extends('layouts.academia')

@push('styles')
<style>
    .page-hero { background: linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%); padding: 120px 0 60px; }
    .page-hero h1 { font-weight: 800; color: #fff; }
    .page-hero p  { color: rgba(255,255,255,0.55); }
    .curso-card { border: none; border-radius: 18px; overflow: hidden; transition: transform .3s, box-shadow .3s; }
    .curso-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
    .curso-card .card-img-top { height: 200px; object-fit: cover; }
    .curso-badge { background: #f59e0b; color: #0f172a; font-size: .72rem; font-weight: 700; padding: 4px 12px; border-radius: 50px; }
    .curso-card .card-body { padding: 20px; }
    .curso-card h5 { font-weight: 700; color: #0f172a; font-size: 1rem; }
    .curso-card p  { font-size: .85rem; color: #64748b; }
    .curso-info span { font-size: .78rem; color: #94a3b8; margin-right: 14px; }
    .btn-curso { background: #0f172a; color: #fff; border-radius: 50px; font-size: .82rem; font-weight: 600; padding: 8px 20px; border: none; transition: background .2s; }
    .btn-curso:hover { background: #f59e0b; color: #0f172a; }
    .filter-btn { border-radius: 50px; font-size: .82rem; font-weight: 600; padding: 6px 18px; border: 2px solid #e2e8f0; color: #64748b; background: transparent; cursor: pointer; transition: all .2s; }
    .filter-btn.active, .filter-btn:hover { background: #0f172a; color: #fff; border-color: #0f172a; }
</style>
@endpush

@section('content')

{{-- Modal para usuarios no logueados --}}
@guest
<div class="modal fade" id="modalLogin" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-body text-center p-5" style="background:linear-gradient(135deg,#0f172a,#1e3a5f)">
                <div style="font-size:3rem;margin-bottom:16px"><i class="bi bi-lock-fill" style="color:#f59e0b"></i></div>
                <h5 class="fw-bold text-white mb-2">Necesitas una cuenta</h5>
                <p style="color:rgba(255,255,255,0.55);font-size:.88rem;margin-bottom:24px">
                    Para inscribirte a un curso debes iniciar sesión o crear una cuenta gratuita.
                </p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('login') }}" class="btn fw-700 px-4 py-2"
                       style="background:#f59e0b;color:#0f172a;border-radius:50px;font-weight:700">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}" class="btn px-4 py-2 fw-600"
                       style="background:rgba(255,255,255,0.1);color:#fff;border-radius:50px;border:1.5px solid rgba(255,255,255,0.2)">
                        <i class="bi bi-person-plus me-1"></i>Registrarse
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endguest

<div class="page-hero text-center">
    <div class="container">
        <span class="curso-badge mb-3 d-inline-block">Oferta Académica 2026</span>
        <h1 class="display-5 mt-2">Nuestros Cursos</h1>
        <p class="lead">Elige el programa que impulse tu futuro profesional</p>
    </div>
</div>

<section class="py-5 bg-light">
    <div class="container">

        {{-- Filtros --}}
        <div class="text-center mb-5 d-flex flex-wrap gap-2 justify-content-center">
            <button class="filter-btn active">Todos</button>
            <button class="filter-btn">Ciencias</button>
            <button class="filter-btn">Humanidades</button>
            <button class="filter-btn">Tecnología</button>
            <button class="filter-btn">Idiomas</button>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <div class="card curso-card shadow-sm h-100">
                    <img src="{{ asset('images/cursos/curso-matematica.jpg') }}" class="card-img-top" alt="Matemática">
                    <div class="card-body d-flex flex-column">
                        <span class="curso-badge mb-2 d-inline-block">Ciencias</span>
                        <h5>Matemática Avanzada</h5>
                        <p>Álgebra, geometría analítica y cálculo diferencial para prepararte en los mejores estándares.</p>
                        <div class="curso-info mb-3">
                            <span><i class="bi bi-clock me-1"></i>3 meses</span>
                            <span><i class="bi bi-people me-1"></i>25 alumnos</span>
                            <span><i class="bi bi-star-fill text-warning me-1"></i>4.9</span>
                        </div>
                        @auth
                            <a href="{{ route('inscripcion') }}" class="btn-curso mt-auto">Inscribirme</a>
                        @else
                            <button type="button" class="btn-curso mt-auto" data-bs-toggle="modal" data-bs-target="#modalLogin">Inscribirme</button>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card curso-card shadow-sm h-100">
                    <img src="{{ asset('images/cursos/curso-comunicacion.jpg') }}" class="card-img-top" alt="Comunicación">
                    <div class="card-body d-flex flex-column">
                        <span class="curso-badge mb-2 d-inline-block">Humanidades</span>
                        <h5>Comunicación y Redacción</h5>
                        <p>Desarrolla habilidades de comprensión lectora, argumentación y escritura académica.</p>
                        <div class="curso-info mb-3">
                            <span><i class="bi bi-clock me-1"></i>2 meses</span>
                            <span><i class="bi bi-people me-1"></i>30 alumnos</span>
                            <span><i class="bi bi-star-fill text-warning me-1"></i>4.8</span>
                        </div>
                        @auth
                            <a href="{{ route('inscripcion') }}" class="btn-curso mt-auto">Inscribirme</a>
                        @else
                            <button type="button" class="btn-curso mt-auto" data-bs-toggle="modal" data-bs-target="#modalLogin">Inscribirme</button>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card curso-card shadow-sm h-100">
                    <img src="{{ asset('images/cursos/curso-ciencias.jpg') }}" class="card-img-top" alt="Ciencias">
                    <div class="card-body d-flex flex-column">
                        <span class="curso-badge mb-2 d-inline-block">Ciencias</span>
                        <h5>Física y Química</h5>
                        <p>Laboratorio virtual y clases prácticas que hacen la ciencia fácil y aplicada al mundo real.</p>
                        <div class="curso-info mb-3">
                            <span><i class="bi bi-clock me-1"></i>4 meses</span>
                            <span><i class="bi bi-people me-1"></i>20 alumnos</span>
                            <span><i class="bi bi-star-fill text-warning me-1"></i>4.7</span>
                        </div>
                        @auth
                            <a href="{{ route('inscripcion') }}" class="btn-curso mt-auto">Inscribirme</a>
                        @else
                            <button type="button" class="btn-curso mt-auto" data-bs-toggle="modal" data-bs-target="#modalLogin">Inscribirme</button>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card curso-card shadow-sm h-100">
                    <img src="{{ asset('images/cursos/curso-ingles.jpg') }}" class="card-img-top" alt="Inglés">
                    <div class="card-body d-flex flex-column">
                        <span class="curso-badge mb-2 d-inline-block">Idiomas</span>
                        <h5>Inglés Intensivo</h5>
                        <p>Del nivel básico al avanzado con metodología comunicativa y práctica oral diaria.</p>
                        <div class="curso-info mb-3">
                            <span><i class="bi bi-clock me-1"></i>6 meses</span>
                            <span><i class="bi bi-people me-1"></i>15 alumnos</span>
                            <span><i class="bi bi-star-fill text-warning me-1"></i>5.0</span>
                        </div>
                        @auth
                            <a href="{{ route('inscripcion') }}" class="btn-curso mt-auto">Inscribirme</a>
                        @else
                            <button type="button" class="btn-curso mt-auto" data-bs-toggle="modal" data-bs-target="#modalLogin">Inscribirme</button>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card curso-card shadow-sm h-100">
                    <img src="{{ asset('images/cursos/curso-computacion.jpg') }}" class="card-img-top" alt="Computación">
                    <div class="card-body d-flex flex-column">
                        <span class="curso-badge mb-2 d-inline-block">Tecnología</span>
                        <h5>Computación e Informática</h5>
                        <p>Office, programación básica y uso de herramientas digitales para el entorno laboral.</p>
                        <div class="curso-info mb-3">
                            <span><i class="bi bi-clock me-1"></i>3 meses</span>
                            <span><i class="bi bi-people me-1"></i>25 alumnos</span>
                            <span><i class="bi bi-star-fill text-warning me-1"></i>4.8</span>
                        </div>
                        @auth
                            <a href="{{ route('inscripcion') }}" class="btn-curso mt-auto">Inscribirme</a>
                        @else
                            <button type="button" class="btn-curso mt-auto" data-bs-toggle="modal" data-bs-target="#modalLogin">Inscribirme</button>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card curso-card shadow-sm h-100">
                    <img src="{{ asset('images/cursos/curso-historia.jpg') }}" class="card-img-top" alt="Historia">
                    <div class="card-body d-flex flex-column">
                        <span class="curso-badge mb-2 d-inline-block">Humanidades</span>
                        <h5>Historia y Geografía</h5>
                        <p>Análisis crítico de eventos históricos y comprensión del mundo contemporáneo.</p>
                        <div class="curso-info mb-3">
                            <span><i class="bi bi-clock me-1"></i>2 meses</span>
                            <span><i class="bi bi-people me-1"></i>28 alumnos</span>
                            <span><i class="bi bi-star-fill text-warning me-1"></i>4.6</span>
                        </div>
                        @auth
                            <a href="{{ route('inscripcion') }}" class="btn-curso mt-auto">Inscribirme</a>
                        @else
                            <button type="button" class="btn-curso mt-auto" data-bs-toggle="modal" data-bs-target="#modalLogin">Inscribirme</button>
                        @endauth
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
