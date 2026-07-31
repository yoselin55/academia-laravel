@extends('layouts.academia')

@push('styles')
<style>
    .page-hero { background: linear-gradient(135deg,#0f172a,#1e3a5f); padding: 120px 0 60px; }
    .page-hero h1 { font-weight: 800; color: #fff; }
    .profile-card { background: #fff; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.08); overflow: hidden; }
    .profile-card-header { background: linear-gradient(135deg,#0f172a,#1e3a5f); padding: 20px 28px; display: flex; align-items: center; gap: 14px; }
    .profile-card-header i { color: #f59e0b; font-size: 1.3rem; }
    .profile-card-header span { color: #fff; font-weight: 700; font-size: 1rem; }
    .profile-card-body { padding: 28px; }
    .form-label { font-weight: 600; font-size: .8rem; text-transform: uppercase; letter-spacing: .4px; color: #374151; margin-bottom: 6px; }
    .form-control { border-radius: 10px; border: 1.5px solid #e5e7eb; padding: 10px 14px; font-size: .9rem; transition: border-color .2s; }
    .form-control:focus { border-color: #f59e0b !important; box-shadow: 0 0 0 3px rgba(245,158,11,.15) !important; }
    .btn-save { background: #f59e0b; color: #0f172a; border: none; border-radius: 10px; font-weight: 700; padding: 10px 28px; transition: all .2s; }
    .btn-save:hover { background: #d97706; color: #fff; }
    .btn-danger { background: #fee2e2; color: #991b1b; border: none; border-radius: 10px; font-weight: 700; padding: 10px 28px; transition: all .2s; }
    .btn-danger:hover { background: #ef4444; color: #fff; }
    .avatar-circle { width: 72px; height: 72px; border-radius: 50%; background: linear-gradient(135deg,#f59e0b,#d97706); display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 800; color: #0f172a; flex-shrink: 0; }
    .curso-item { display: flex; align-items: center; gap: 14px; padding: 14px 0; border-bottom: 1px solid #f1f5f9; }
    .curso-item:last-child { border-bottom: none; }
    .curso-icon { width: 42px; height: 42px; border-radius: 10px; background: linear-gradient(135deg,#0f172a,#1e3a5f); display: flex; align-items: center; justify-content: center; color: #f59e0b; font-size: 1.1rem; flex-shrink: 0; }
    .curso-name { font-weight: 700; color: #0f172a; font-size: .9rem; }
    .curso-meta { font-size: .75rem; color: #94a3b8; }
    .estado-badge { font-size: .7rem; font-weight: 700; padding: 3px 10px; border-radius: 50px; background: #dcfce7; color: #166534; }
</style>
@endpush

@section('content')

<div class="page-hero text-center">
    <div class="container">
        <div class="avatar-circle mx-auto mb-3">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
        <h1 class="h3 mt-2">{{ Auth::user()->name }}</h1>
        <p style="color:rgba(255,255,255,.45);font-size:.88rem">
            {{ Auth::user()->role === 'admin' ? 'Administrador' : 'Alumno' }}
            &nbsp;·&nbsp;{{ Auth::user()->email }}
        </p>
    </div>
</div>

<section class="py-5" style="background:#f8fafc">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-7">

                {{-- Mis cursos --}}
                @if(Auth::user()->role !== 'admin')
                <div class="profile-card mb-4">
                    <div class="profile-card-header">
                        <i class="bi bi-mortarboard-fill"></i>
                        <span>Mis cursos comprados</span>
                        @if($inscripciones->count() > 0)
                            <span class="ms-auto" style="background:rgba(245,158,11,.2);color:#f59e0b;font-size:.72rem;font-weight:700;padding:3px 10px;border-radius:50px">
                                {{ $inscripciones->count() }} {{ $inscripciones->count() === 1 ? 'curso' : 'cursos' }}
                            </span>
                        @endif
                    </div>
                    <div class="profile-card-body">
                        @if($inscripciones->isEmpty())
                            <div class="text-center py-4">
                                <i class="bi bi-cart-x" style="font-size:2.5rem;color:#cbd5e1"></i>
                                <p class="text-muted mt-2 mb-3" style="font-size:.88rem">Aún no has comprado ningún curso.</p>
                                <a href="{{ route('cursos') }}" class="btn-save" style="text-decoration:none;padding:8px 20px;font-size:.82rem">
                                    <i class="bi bi-search me-1"></i>Ver cursos disponibles
                                </a>
                            </div>
                        @else
                            @php
                                $iconos = [
                                    'matematica'   => 'bi-calculator',
                                    'comunicacion' => 'bi-chat-quote-fill',
                                    'ciencias'     => 'bi-lightning-fill',
                                    'ingles'       => 'bi-translate',
                                    'computacion'  => 'bi-laptop-fill',
                                    'historia'     => 'bi-globe-americas',
                                ];
                            @endphp
                            @foreach($inscripciones as $ins)
                            <div class="curso-item">
                                <div class="curso-icon">
                                    <i class="bi {{ $iconos[$ins->curso] ?? 'bi-book-fill' }}"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="curso-name">{{ \App\Models\Inscripcion::nombreCurso($ins->curso) }}</div>
                                    <div class="curso-meta">
                                        @if($ins->turno) <i class="bi bi-clock me-1"></i>{{ $ins->turno }} &nbsp;·&nbsp; @endif
                                        <i class="bi bi-calendar3 me-1"></i>{{ $ins->created_at->format('d/m/Y') }}
                                    </div>
                                </div>
                                <span class="estado-badge"><i class="bi bi-check2 me-1"></i>Inscrito</span>
                            </div>
                            @endforeach

                            @php
                                $precios = ['matematica'=>150,'comunicacion'=>120,'ciencias'=>140,'ingles'=>180,'computacion'=>160,'historia'=>110];
                                $totalInvertido = $inscripciones->sum(fn($i) => $precios[$i->curso] ?? 0);
                            @endphp
                            <div class="mt-3 pt-3 d-flex justify-content-between align-items-center" style="border-top:1px solid #f1f5f9">
                                <span style="font-size:.78rem;color:#94a3b8">Total invertido</span>
                                <span style="font-weight:800;color:#f59e0b;font-size:1.1rem">S/. {{ number_format($totalInvertido, 2) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Información del perfil --}}
                <div class="profile-card mb-4">
                    <div class="profile-card-header">
                        <i class="bi bi-person-fill"></i>
                        <span>Información del perfil</span>
                    </div>
                    <div class="profile-card-body">
                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('patch')

                            <div class="mb-3">
                                <label class="form-label">Nombre completo</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" required autofocus>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Correo electrónico</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="d-flex align-items-center gap-3">
                                <button type="submit" class="btn-save">
                                    <i class="bi bi-check-lg me-1"></i>Guardar cambios
                                </button>
                                @if(session('status') === 'profile-updated')
                                    <span class="text-success fw-600" style="font-size:.85rem">
                                        <i class="bi bi-check-circle me-1"></i>¡Guardado!
                                    </span>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Cambiar contraseña --}}
                <div class="profile-card mb-4">
                    <div class="profile-card-header">
                        <i class="bi bi-lock-fill"></i>
                        <span>Cambiar contraseña</span>
                    </div>
                    <div class="profile-card-body">
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('put')

                            <div class="mb-3">
                                <label class="form-label">Contraseña actual</label>
                                <input type="password" name="current_password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                       autocomplete="current-password">
                                @error('current_password', 'updatePassword')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nueva contraseña</label>
                                <input type="password" name="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                       autocomplete="new-password">
                                @error('password', 'updatePassword')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Confirmar nueva contraseña</label>
                                <input type="password" name="password_confirmation" class="form-control"
                                       autocomplete="new-password">
                            </div>

                            <div class="d-flex align-items-center gap-3">
                                <button type="submit" class="btn-save">
                                    <i class="bi bi-shield-lock me-1"></i>Actualizar contraseña
                                </button>
                                @if(session('status') === 'password-updated')
                                    <span class="text-success fw-600" style="font-size:.85rem">
                                        <i class="bi bi-check-circle me-1"></i>¡Actualizada!
                                    </span>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Eliminar cuenta --}}
                <div class="profile-card">
                    <div class="profile-card-header" style="background:linear-gradient(135deg,#7f1d1d,#991b1b)">
                        <i class="bi bi-exclamation-triangle-fill" style="color:#fca5a5"></i>
                        <span>Zona peligrosa</span>
                    </div>
                    <div class="profile-card-body">
                        <p class="text-muted mb-4" style="font-size:.88rem">
                            Una vez eliminada tu cuenta, todos los datos serán borrados permanentemente.
                        </p>
                        <button type="button" class="btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar">
                            <i class="bi bi-trash3 me-1"></i>Eliminar mi cuenta
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- Modal confirmar eliminación --}}
<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-body p-5" style="background:#fff">
                <h5 class="fw-bold mb-2" style="color:#0f172a">¿Eliminar tu cuenta?</h5>
                <p class="text-muted mb-4" style="font-size:.88rem">Esta acción es irreversible. Ingresa tu contraseña para confirmar.</p>
                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                               placeholder="Tu contraseña actual" required>
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn-danger flex-grow-1">
                            <i class="bi bi-trash3 me-1"></i>Sí, eliminar
                        </button>
                        <button type="button" class="btn btn-outline-secondary flex-grow-1 rounded-3" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
