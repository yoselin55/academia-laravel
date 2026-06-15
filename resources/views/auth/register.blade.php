@extends('layouts.academia')

@section('content')
<div class="container mt-5 pt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">

                <div class="card-header bg-dark text-white text-center py-3">
                    <img src="{{ asset('images/img/logo.png') }}" alt="Logo" height="50" class="me-2">
                    <span class="fs-5 fw-semibold">Crear Cuenta de Alumno</span>
                </div>

                <div class="card-body p-4">

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-medium">Nombre completo</label>
                            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Tu nombre">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">Correo electrónico</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="correo@ejemplo.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">Contraseña</label>
                            <input type="password" name="password" required
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Mínimo 8 caracteres">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Confirmar contraseña</label>
                            <input type="password" name="password_confirmation" required
                                class="form-control"
                                placeholder="Repite tu contraseña">
                        </div>

                        <div class="alert d-flex align-items-center gap-2 py-2" style="background:#fef3c7;border:none;border-radius:10px;font-size:.82rem;color:#78350f">
                            <i class="bi bi-info-circle-fill" style="color:#f59e0b"></i>
                            Tu cuenta se creará como <strong>Alumno</strong>. Los administradores son asignados por la institución.
                        </div>

                        <div class="d-grid mt-3">
                            <button type="submit" class="btn btn-dark btn-lg">
                                <i class="bi bi-person-plus me-2"></i>Registrarse como Alumno
                            </button>
                        </div>
                    </form>

                </div>

                <div class="card-footer text-center py-3 bg-light">
                    ¿Ya tienes cuenta?
                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Inicia sesión aquí</a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
