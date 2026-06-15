@php $alumno = $alumno ?? null; @endphp

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Corrige los siguientes errores:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label fw-medium">Nombre <span class="text-danger">*</span></label>
        <input type="text" name="nombre"
               value="{{ old('nombre', $alumno?->nombre) }}"
               class="form-control @error('nombre') is-invalid @enderror"
               placeholder="Nombre del alumno">
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-medium">Apellido <span class="text-danger">*</span></label>
        <input type="text" name="apellido"
               value="{{ old('apellido', $alumno?->apellido) }}"
               class="form-control @error('apellido') is-invalid @enderror"
               placeholder="Apellido del alumno">
        @error('apellido') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-medium">Correo electrónico <span class="text-danger">*</span></label>
        <input type="email" name="email"
               value="{{ old('email', $alumno?->email) }}"
               class="form-control @error('email') is-invalid @enderror"
               placeholder="correo@ejemplo.com">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-medium">Teléfono</label>
        <input type="text" name="telefono"
               value="{{ old('telefono', $alumno?->telefono) }}"
               class="form-control @error('telefono') is-invalid @enderror"
               placeholder="Ej: 987654321">
        @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-medium">Curso <span class="text-danger">*</span></label>
        <input type="text" name="curso"
               value="{{ old('curso', $alumno?->curso) }}"
               class="form-control @error('curso') is-invalid @enderror"
               placeholder="Ej: Inglés Avanzado">
        @error('curso') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-medium">Estado <span class="text-danger">*</span></label>
        <select name="estado" class="form-select @error('estado') is-invalid @enderror">
            <option value="activo"   {{ old('estado', $alumno?->estado) === 'activo'   ? 'selected' : '' }}>Activo</option>
            <option value="inactivo" {{ old('estado', $alumno?->estado) === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
        </select>
        @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-medium">Foto del alumno</label>

        @if($alumno?->foto)
            <div class="mb-2 d-flex align-items-center gap-3">
                <img src="{{ asset('fotos/alumnos/' . $alumno->foto) }}"
                     alt="Foto actual"
                     class="rounded"
                     style="width:80px;height:80px;object-fit:cover;">
                <span class="text-muted small">Foto actual. Sube una nueva para reemplazarla.</span>
            </div>
        @endif

        <input type="file" name="foto" accept="image/*"
               class="form-control @error('foto') is-invalid @enderror"
               id="fotoInput"
               onchange="previewFoto(this)">
        <div class="form-text">JPG, PNG o WEBP. Máx. 2 MB.</div>
        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <div id="fotoPreview" class="mt-2" style="display:none;">
            <img id="fotoPreviewImg" src="" alt="Vista previa"
                 class="rounded"
                 style="width:80px;height:80px;object-fit:cover;">
            <span class="text-muted small ms-2">Vista previa</span>
        </div>
    </div>

</div>

@push('scripts')
<script>
function previewFoto(input) {
    const preview = document.getElementById('fotoPreview');
    const img = document.getElementById('fotoPreviewImg');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { img.src = e.target.result; preview.style.display = 'flex'; preview.style.alignItems = 'center'; };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
