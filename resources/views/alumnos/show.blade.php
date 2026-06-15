@extends('layouts.academia')

@section('content')
<div class="container mt-5 pt-4 mb-5">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('alumnos.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h2 class="fw-bold mb-0"><i class="bi bi-person-badge me-2"></i>Detalle del Alumno</h2>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="row g-4">

                {{-- Foto --}}
                <div class="col-md-3 text-center">
                    @if($alumno->foto)
                        <img src="{{ asset('fotos/alumnos/' . $alumno->foto) }}"
                             alt="Foto de {{ $alumno->nombre }}"
                             class="rounded-circle shadow"
                             style="width:150px;height:150px;object-fit:cover;">
                    @else
                        <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center text-white shadow"
                             style="width:150px;height:150px;font-size:3rem;">
                            <i class="bi bi-person"></i>
                        </div>
                    @endif
                    <h5 class="mt-3 fw-bold">{{ $alumno->nombre }} {{ $alumno->apellido }}</h5>
                    @if($alumno->estado === 'activo')
                        <span class="badge bg-success fs-6">Activo</span>
                    @else
                        <span class="badge bg-secondary fs-6">Inactivo</span>
                    @endif
                </div>

                {{-- Datos --}}
                <div class="col-md-9">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Nombre completo</p>
                            <p class="fw-semibold mb-0">{{ $alumno->nombre }} {{ $alumno->apellido }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Correo electrónico</p>
                            <p class="fw-semibold mb-0">{{ $alumno->email }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Teléfono</p>
                            <p class="fw-semibold mb-0">{{ $alumno->telefono ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Curso</p>
                            <p class="fw-semibold mb-0">{{ $alumno->curso }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Registrado</p>
                            <p class="fw-semibold mb-0">{{ $alumno->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('alumnos.edit', $alumno) }}" class="btn btn-warning text-dark fw-semibold">
                            <i class="bi bi-pencil me-1"></i> Editar
                        </a>
                        <form action="{{ route('alumnos.destroy', $alumno) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar al alumno {{ $alumno->nombre }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-trash me-1"></i> Eliminar
                            </button>
                        </form>
                        <a href="{{ route('alumnos.index') }}" class="btn btn-outline-secondary">
                            Volver a la lista
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
