@extends('layouts.academia')

@push('styles')
<style>
    .page-hero { background: linear-gradient(135deg,#0f172a,#1e3a5f); padding: 120px 0 60px; }
    .page-hero h1 { font-weight: 800; color: #fff; }
    .stat-pill { background: #fff; border-radius: 14px; padding: 20px 24px; box-shadow: 0 4px 16px rgba(0,0,0,0.07); text-align: center; }
    .stat-pill .num { font-size: 2rem; font-weight: 800; color: #0f172a; }
    .stat-pill .lbl { font-size: .78rem; color: #94a3b8; font-weight: 500; }
    .curso-badge { font-size: .7rem; font-weight: 700; padding: 3px 10px; border-radius: 50px; }
    .table th { font-size: .78rem; text-transform: uppercase; letter-spacing: .5px; color: #64748b; border-bottom: 2px solid #f1f5f9; }
    .table td { font-size: .88rem; vertical-align: middle; }
    .btn-del { background: #fee2e2; color: #991b1b; border: none; border-radius: 8px; padding: 4px 10px; font-size: .78rem; }
    .btn-del:hover { background: #ef4444; color: #fff; }
</style>
@endpush

@section('content')

<div class="page-hero text-center">
    <div class="container">
        <span style="background:#f59e0b;color:#0f172a;font-size:.72rem;font-weight:700;padding:4px 14px;border-radius:50px" class="d-inline-block mb-3">Panel Admin</span>
        <h1 class="display-5 mt-2">Inscripciones Recibidas</h1>
        <p style="color:rgba(255,255,255,.5)">Alumnos que se han inscrito a los cursos</p>
    </div>
</div>

<section class="py-5" style="background:#f8fafc">
    <div class="container">

        @if(session('ok'))
            <div class="alert alert-success border-0 rounded-3 mb-4">{{ session('ok') }}</div>
        @endif

        {{-- Stats --}}
        <div class="row g-3 mb-5">
            <div class="col-6 col-md-3">
                <div class="stat-pill">
                    <div class="num">{{ $inscripciones->count() }}</div>
                    <div class="lbl">Total inscritos</div>
                </div>
            </div>
            @foreach($porCurso as $curso => $grupo)
            <div class="col-6 col-md-3">
                <div class="stat-pill">
                    <div class="num">{{ $grupo->count() }}</div>
                    <div class="lbl">{{ \App\Models\Inscripcion::nombreCurso($curso) }}</div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Tabla --}}
        @if($inscripciones->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size:3rem;color:#cbd5e1"></i>
                <p class="mt-3 text-muted">Aún no hay inscripciones registradas.</p>
            </div>
        @else
        <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead style="background:#f8fafc">
                        <tr>
                            <th class="ps-4 py-3">#</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Celular</th>
                            <th>Curso</th>
                            <th>Turno</th>
                            <th>Fecha</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inscripciones as $i)
                        <tr>
                            <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                            <td class="fw-600">{{ $i->nombre }}</td>
                            <td>{{ $i->correo }}</td>
                            <td>{{ $i->celular }}</td>
                            <td>
                                <span class="curso-badge" style="background:#dbeafe;color:#1d4ed8">
                                    {{ \App\Models\Inscripcion::nombreCurso($i->curso) }}
                                </span>
                            </td>
                            <td>{{ $i->turno ? ucfirst($i->turno) : '—' }}</td>
                            <td class="text-muted" style="font-size:.8rem">{{ $i->created_at->format('d/m/Y') }}</td>
                            <td>
                                <form action="{{ route('admin.inscripciones.destroy', $i) }}" method="POST" onsubmit="return confirm('¿Eliminar esta inscripción?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-del"><i class="bi bi-trash3"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <div class="mt-4 d-flex gap-2">
            <a href="{{ route('admin.admins') }}" class="btn btn-dark btn-sm rounded-3 px-4">
                <i class="bi bi-shield-lock me-2"></i>Gestionar Admins
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>

    </div>
</section>

@endsection
