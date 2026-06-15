@extends('layouts.academia')

@section('content')
<div class="container mt-5 pt-4 mb-5">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('alumnos.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h2 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2"></i>Editar Alumno</h2>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('alumnos.update', $alumno) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('alumnos._form')
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-warning px-4 text-dark fw-semibold">
                        <i class="bi bi-floppy me-1"></i> Actualizar
                    </button>
                    <a href="{{ route('alumnos.index') }}" class="btn btn-outline-secondary px-4">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
