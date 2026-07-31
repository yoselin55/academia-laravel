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
    .precio { font-size: 1.25rem; font-weight: 800; color: #0f172a; }
    .precio span { font-size: .72rem; font-weight: 500; color: #94a3b8; }
    .btn-carrito { background: #0f172a; color: #fff; border-radius: 50px; font-size: .82rem; font-weight: 600; padding: 8px 20px; border: none; transition: background .2s; }
    .btn-carrito:hover { background: #f59e0b; color: #0f172a; }
    .btn-carrito-outline { border: 2px solid #0f172a; color: #0f172a; background: transparent; border-radius: 50px; font-size: .82rem; font-weight: 600; padding: 6px 16px; transition: all .2s; }
    .btn-carrito-outline:hover { background: #0f172a; color: #fff; }
    .filter-btn { border-radius: 50px; font-size: .82rem; font-weight: 600; padding: 6px 18px; border: 2px solid #e2e8f0; color: #64748b; background: transparent; cursor: pointer; transition: all .2s; }
    .filter-btn.active, .filter-btn:hover { background: #0f172a; color: #fff; border-color: #0f172a; }
    .added-badge { background: #dcfce7; color: #166534; border-radius: 50px; font-size: .72rem; font-weight: 700; padding: 3px 10px; }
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
                    Para agregar cursos al carrito debes iniciar sesión o crear una cuenta gratuita.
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

        @if(session('cart_added'))
            <div class="alert border-0 rounded-3 mb-4 d-flex align-items-center gap-2"
                 style="background:#f0fdf4;color:#166534">
                <i class="bi bi-cart-check-fill fs-5"></i>
                <strong>{{ session('cart_added') }}</strong> fue agregado al carrito.
                <a href="{{ route('carrito.index') }}" class="ms-auto btn btn-sm btn-success rounded-pill">
                    Ver carrito <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info border-0 rounded-3 mb-4">{{ session('info') }}</div>
        @endif

        {{-- Filtros --}}
        <div class="text-center mb-5 d-flex flex-wrap gap-2 justify-content-center">
            <button class="filter-btn active">Todos</button>
            <button class="filter-btn">Ciencias</button>
            <button class="filter-btn">Humanidades</button>
            <button class="filter-btn">Tecnología</button>
            <button class="filter-btn">Idiomas</button>
        </div>

        <div class="row g-4">

            @php
                $enCarrito = array_keys(session('carrito', []));
                $cursos = [
                    ['slug'=>'matematica',   'img'=>'curso-matematica.jpg',   'cat'=>'Ciencias',     'nombre'=>'Matemática Avanzada',      'desc'=>'Álgebra, geometría analítica y cálculo diferencial para prepararte en los mejores estándares.',     'dur'=>'3 meses','alumnos'=>25,'rating'=>4.9,'precio'=>150],
                    ['slug'=>'comunicacion', 'img'=>'curso-comunicacion.jpg', 'cat'=>'Humanidades',  'nombre'=>'Comunicación y Redacción',  'desc'=>'Desarrolla habilidades de comprensión lectora, argumentación y escritura académica.',              'dur'=>'2 meses','alumnos'=>30,'rating'=>4.8,'precio'=>120],
                    ['slug'=>'ciencias',     'img'=>'curso-ciencias.jpg',     'cat'=>'Ciencias',     'nombre'=>'Física y Química',          'desc'=>'Laboratorio virtual y clases prácticas que hacen la ciencia fácil y aplicada al mundo real.',    'dur'=>'4 meses','alumnos'=>20,'rating'=>4.7,'precio'=>140],
                    ['slug'=>'ingles',       'img'=>'curso-ingles.jpg',       'cat'=>'Idiomas',      'nombre'=>'Inglés Intensivo',          'desc'=>'Del nivel básico al avanzado con metodología comunicativa y práctica oral diaria.',               'dur'=>'6 meses','alumnos'=>15,'rating'=>5.0,'precio'=>180],
                    ['slug'=>'computacion',  'img'=>'curso-computacion.jpg',  'cat'=>'Tecnología',   'nombre'=>'Computación e Informática', 'desc'=>'Office, programación básica y uso de herramientas digitales para el entorno laboral.',            'dur'=>'3 meses','alumnos'=>25,'rating'=>4.8,'precio'=>160],
                    ['slug'=>'historia',     'img'=>'curso-historia.jpg',     'cat'=>'Humanidades',  'nombre'=>'Historia y Geografía',      'desc'=>'Análisis crítico de eventos históricos y comprensión del mundo contemporáneo.',                   'dur'=>'2 meses','alumnos'=>28,'rating'=>4.6,'precio'=>110],
                ];
            @endphp

            @foreach($cursos as $c)
            <div class="col-md-6 col-lg-4">
                <div class="card curso-card shadow-sm h-100">
                    <img src="{{ asset('images/cursos/'.$c['img']) }}" class="card-img-top" alt="{{ $c['nombre'] }}">
                    <div class="card-body d-flex flex-column">
                        <span class="curso-badge mb-2 d-inline-block">{{ $c['cat'] }}</span>
                        <h5>{{ $c['nombre'] }}</h5>
                        <p>{{ $c['desc'] }}</p>
                        <div class="curso-info mb-3">
                            <span><i class="bi bi-clock me-1"></i>{{ $c['dur'] }}</span>
                            <span><i class="bi bi-people me-1"></i>{{ $c['alumnos'] }} alumnos</span>
                            <span><i class="bi bi-star-fill text-warning me-1"></i>{{ $c['rating'] }}</span>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <div class="precio">
                                S/. {{ $c['precio'] }}<br>
                                <span>por curso</span>
                            </div>

                            @if(in_array($c['slug'], $enCarrito))
                                <span class="added-badge"><i class="bi bi-check2 me-1"></i>En carrito</span>
                            @else
                                @auth
                                    <form method="POST" action="{{ route('carrito.add', $c['slug']) }}">
                                        @csrf
                                        <button type="submit" class="btn-carrito">
                                            <i class="bi bi-cart-plus me-1"></i>Agregar
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn-carrito" data-bs-toggle="modal" data-bs-target="#modalLogin">
                                        <i class="bi bi-cart-plus me-1"></i>Agregar
                                    </button>
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>

        @auth
        @if(!empty(session('carrito')))
        <div class="text-center mt-5">
            <a href="{{ route('carrito.index') }}" class="btn btn-dark rounded-pill px-5 py-3 fw-700" style="font-size:.95rem">
                <i class="bi bi-cart3 me-2"></i>Ver mi carrito ({{ count(session('carrito')) }} {{ count(session('carrito')) === 1 ? 'curso' : 'cursos' }})
                &nbsp;—&nbsp; S/. {{ collect(session('carrito'))->sum('precio') }}
            </a>
        </div>
        @endif
        @endauth

    </div>
</section>

@endsection
