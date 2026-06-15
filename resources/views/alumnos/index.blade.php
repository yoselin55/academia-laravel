@extends('layouts.academia')

@section('content')
<div class="container mt-5 pt-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0"><i class="bi bi-people me-2"></i>Gestión de Alumnos</h2>
        <a href="{{ route('alumnos.create') }}" class="btn btn-dark">
            <i class="bi bi-person-plus me-1"></i> Nuevo Alumno
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="px-3 py-3">Foto</th>
                            <th class="py-3">Nombre</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">Teléfono</th>
                            <th class="py-3">Curso</th>
                            <th class="py-3">Estado</th>
                            <th class="py-3 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alumnos as $alumno)
                            <tr>
                                <td class="px-3">
                                    @if($alumno->foto)
                                        <img src="{{ asset('fotos/alumnos/' . $alumno->foto) }}"
                                             alt="Foto"
                                             class="rounded-circle"
                                             style="width:45px;height:45px;object-fit:cover;">
                                    @else
                                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white"
                                             style="width:45px;height:45px;font-size:1.2rem;">
                                            <i class="bi bi-person"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $alumno->nombre }} {{ $alumno->apellido }}</span>
                                </td>
                                <td class="text-muted">{{ $alumno->email }}</td>
                                <td class="text-muted">{{ $alumno->telefono ?? '—' }}</td>
                                <td>{{ $alumno->curso }}</td>
                                <td>
                                    @if($alumno->estado === 'activo')
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('alumnos.show', $alumno) }}"
                                       class="btn btn-sm btn-outline-dark me-1" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('alumnos.edit', $alumno) }}"
                                       class="btn btn-sm btn-outline-warning me-1" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('alumnos.destroy', $alumno) }}" method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('¿Eliminar al alumno {{ $alumno->nombre }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    No hay alumnos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $alumnos->links() }}
    </div>

</div>
@endsection
