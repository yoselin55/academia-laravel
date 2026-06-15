@extends('layouts.academia')

@push('styles')
<style>
    .page-hero { background: linear-gradient(135deg,#0f172a,#1e3a5f); padding: 120px 0 60px; }
    .page-hero h1 { font-weight: 800; color: #fff; }
    .form-card { background: #fff; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.08); padding: 32px; }
    .form-label { font-weight: 600; font-size: .8rem; text-transform: uppercase; letter-spacing: .4px; color: #374151; }
    .form-control { border-radius: 10px; border: 1.5px solid #e5e7eb; padding: 10px 14px; }
    .form-control:focus { border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245,158,11,.15); }
    .btn-crear { background: #f59e0b; color: #0f172a; border: none; border-radius: 10px; font-weight: 700; padding: 11px 24px; }
    .btn-crear:hover { background: #d97706; color: #fff; }
    .admin-row { background: #fff; border-radius: 14px; padding: 16px 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 14px; }
    .admin-avatar { width: 46px; height: 46px; border-radius: 50%; background: linear-gradient(135deg,#0f172a,#1e3a5f); display: flex; align-items: center; justify-content: center; color: #f59e0b; font-weight: 800; font-size: 1.1rem; flex-shrink: 0; }
    .btn-del { background: #fee2e2; color: #991b1b; border: none; border-radius: 8px; padding: 5px 12px; font-size: .8rem; }
    .btn-del:hover { background: #ef4444; color: #fff; }
    .badge-you { background: #f59e0b; color: #0f172a; font-size: .68rem; font-weight: 700; padding: 2px 8px; border-radius: 50px; }
</style>
@endpush

@section('content')

<div class="page-hero text-center">
    <div class="container">
        <span style="background:#f59e0b;color:#0f172a;font-size:.72rem;font-weight:700;padding:4px 14px;border-radius:50px" class="d-inline-block mb-3">Panel Admin</span>
        <h1 class="display-5 mt-2">Gestión de Administradores</h1>
        <p style="color:rgba(255,255,255,.5)">Crea y gestiona las cuentas con acceso de administrador</p>
    </div>
</div>

<section class="py-5" style="background:#f8fafc">
    <div class="container">

        @if(session('ok'))
            <div class="alert alert-success border-0 rounded-3 mb-4">{{ session('ok') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 rounded-3 mb-4">{{ session('error') }}</div>
        @endif

        <div class="row g-5 align-items-start">

            {{-- Lista de admins --}}
            <div class="col-lg-6">
                <h5 class="fw-bold mb-3" style="color:#0f172a">
                    <i class="bi bi-shield-check me-2" style="color:#f59e0b"></i>Administradores actuales
                </h5>

                <div class="d-flex flex-column gap-3">
                    @foreach($admins as $admin)
                    <div class="admin-row">
                        <div class="admin-avatar">{{ strtoupper(substr($admin->name, 0, 1)) }}</div>
                        <div class="flex-grow-1">
                            <div class="fw-700" style="font-size:.92rem;font-weight:700">
                                {{ $admin->name }}
                                @if($admin->id === auth()->id())
                                    <span class="badge-you ms-1">Tú</span>
                                @endif
                            </div>
                            <div class="text-muted" style="font-size:.8rem">{{ $admin->email }}</div>
                        </div>
                        @if($admin->id !== auth()->id())
                        <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar a {{ $admin->name }} como administrador?')">
                            @csrf @method('DELETE')
                            <button class="btn-del"><i class="bi bi-trash3"></i></button>
                        </form>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Formulario nuevo admin --}}
            <div class="col-lg-6">
                <div class="form-card">
                    <h5 class="fw-bold mb-1" style="color:#0f172a">
                        <i class="bi bi-person-plus me-2" style="color:#f59e0b"></i>Crear nuevo administrador
                    </h5>
                    <p class="text-muted mb-4" style="font-size:.83rem">La cuenta tendrá acceso completo al panel de administración.</p>

                    <form action="{{ route('admin.admins.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nombre completo</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Nombre del administrador" value="{{ old('name') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Correo electrónico</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   placeholder="correo@ejemplo.com" value="{{ old('email') }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Mínimo 8 caracteres" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Confirmar contraseña</label>
                            <input type="password" name="password_confirmation" class="form-control"
                                   placeholder="Repite la contraseña" required>
                        </div>
                        <button type="submit" class="btn-crear w-100">
                            <i class="bi bi-shield-plus me-2"></i>Crear Administrador
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <div class="mt-4 d-flex gap-2">
            <a href="{{ route('admin.inscripciones') }}" class="btn btn-dark btn-sm rounded-3 px-4">
                <i class="bi bi-people me-2"></i>Ver Inscripciones
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>

    </div>
</section>

@endsection
