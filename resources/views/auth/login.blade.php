@extends('layouts.academia')

@section('content')
<div class="container mt-5 pt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">

                <div class="card-header bg-dark text-white text-center py-3">
                    <img src="{{ asset('images/img/logo.png') }}" alt="Logo" height="50" class="me-2">
                    <span class="fs-5 fw-semibold">Iniciar Sesión</span>
                </div>

                <div class="card-body p-4">

                    @if (session('status'))
                        <div class="alert alert-success mb-3">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-medium">Correo electrónico</label>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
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
                                placeholder="••••••••">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input">
                            <label class="form-check-label" for="remember">Recordarme</label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark btn-lg">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar
                            </button>
                        </div>
                    </form>

                </div>

                <div class="card-footer text-center py-3 bg-light">
                    ¿No tienes cuenta?
                    <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Regístrate aquí</a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
