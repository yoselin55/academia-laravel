@extends('layouts.academia')

@push('styles')
<style>
    .dash-hero { background: linear-gradient(135deg,#0f172a,#1e3a5f); padding: 120px 0 60px; }
    .dash-card { border: none; border-radius: 18px; box-shadow: 0 8px 30px rgba(0,0,0,0.08); }
    .dash-action { border-radius: 14px; padding: 24px; text-decoration: none; display: flex; align-items: center; gap: 16px; transition: transform .2s, box-shadow .2s; }
    .dash-action:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
    .dash-icon { width: 52px; height: 52px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; }
</style>
@endpush

@section('content')

<div class="dash-hero text-center text-white">
    <div class="container">
        <div class="mb-3" style="font-size:3rem">
            @if(Auth::user()->role === 'admin')
                <i class="bi bi-shield-check" style="color:#f59e0b"></i>
            @else
                <i class="bi bi-person-circle" style="color:#f59e0b"></i>
            @endif
        </div>
        <h1 class="fw-800 h3">Bienvenido/a, {{ Auth::user()->name }}</h1>
        <p style="color:rgba(255,255,255,0.5);font-size:.9rem">
            @if(Auth::user()->role === 'admin')
                Panel de Administrador
            @else
                Panel del Alumno
            @endif
        </p>
    </div>
</div>

<section class="py-5" style="background:#f8fafc">
    <div class="container">
        <div class="row g-4 justify-content-center">

            @if(Auth::user()->role === 'admin')
            {{-- PANEL ADMINISTRADOR --}}
            <div class="col-12">
                <p class="fw-bold text-muted small text-uppercase letter-spacing-1 mb-3">Opciones de administrador</p>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.inscripciones') }}" class="dash-action dash-card" style="background:#fff;color:#0f172a">
                    <div class="dash-icon" style="background:#dbeafe">
                        <i class="bi bi-people-fill" style="color:#1d4ed8"></i>
                    </div>
                    <div>
                        <div class="fw-700" style="font-weight:700">Ver Inscripciones</div>
                        <div class="text-muted" style="font-size:.82rem">Alumnos inscritos y sus cursos</div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.admins') }}" class="dash-action dash-card" style="background:#fff;color:#0f172a">
                    <div class="dash-icon" style="background:#d1fae5">
                        <i class="bi bi-shield-lock-fill" style="color:#065f46"></i>
                    </div>
                    <div>
                        <div class="fw-700" style="font-weight:700">Gestionar Admins</div>
                        <div class="text-muted" style="font-size:.82rem">Crear y eliminar administradores</div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('profile.edit') }}" class="dash-action dash-card" style="background:#fff;color:#0f172a">
                    <div class="dash-icon" style="background:#fef3c7">
                        <i class="bi bi-gear-fill" style="color:#92400e"></i>
                    </div>
                    <div>
                        <div class="fw-700" style="font-weight:700">Mi Perfil</div>
                        <div class="text-muted" style="font-size:.82rem">Editar datos de la cuenta</div>
                    </div>
                </a>
            </div>

            @else
            {{-- PANEL ALUMNO --}}
            <div class="col-12">
                <p class="fw-bold text-muted small text-uppercase mb-3">Tu área personal</p>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('cursos') }}" class="dash-action dash-card" style="background:#fff;color:#0f172a">
                    <div class="dash-icon" style="background:#dbeafe">
                        <i class="bi bi-book-fill" style="color:#1d4ed8"></i>
                    </div>
                    <div>
                        <div class="fw-700" style="font-weight:700">Ver Cursos</div>
                        <div class="text-muted" style="font-size:.82rem">Explora nuestra oferta académica</div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('biblioteca') }}" class="dash-action dash-card" style="background:#fff;color:#0f172a">
                    <div class="dash-icon" style="background:#d1fae5">
                        <i class="bi bi-journal-bookmarks-fill" style="color:#065f46"></i>
                    </div>
                    <div>
                        <div class="fw-700" style="font-weight:700">Biblioteca Digital</div>
                        <div class="text-muted" style="font-size:.82rem">Accede a libros y materiales</div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('profile.edit') }}" class="dash-action dash-card" style="background:#fff;color:#0f172a">
                    <div class="dash-icon" style="background:#fef3c7">
                        <i class="bi bi-person-fill" style="color:#92400e"></i>
                    </div>
                    <div>
                        <div class="fw-700" style="font-weight:700">Mi Perfil</div>
                        <div class="text-muted" style="font-size:.82rem">Editar mis datos personales</div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('carrito.index') }}" class="dash-action dash-card" style="background:#fff;color:#0f172a">
                    <div class="dash-icon" style="background:#fce7f3">
                        <i class="bi bi-cart3" style="color:#9d174d"></i>
                    </div>
                    <div>
                        <div class="fw-700" style="font-weight:700">Mi Carrito</div>
                        <div class="text-muted" style="font-size:.82rem">
                            @php $n = count(session('carrito',[])); @endphp
                            {{ $n > 0 ? $n.' curso(s) por pagar' : 'Ver y pagar cursos' }}
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 mt-2">
                <div class="p-4 rounded-4 text-center" style="background:linear-gradient(135deg,#0f172a,#1e3a5f);color:#fff">
                    <i class="bi bi-cart-plus me-2" style="color:#f59e0b"></i>
                    <span style="font-size:.88rem">¿Quieres comprar un curso?
                        <a href="{{ route('cursos') }}" style="color:#f59e0b;font-weight:700"> Ver cursos y precios</a>
                    </span>
                </div>
            </div>
            @endif

        </div>
    </div>
</section>

@endsection
