@extends('layouts.academia')

@push('styles')
<style>
    .page-hero { background: linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%); padding: 120px 0 60px; }
    .page-hero h1 { font-weight: 800; color: #fff; }
    .page-hero p  { color: rgba(255,255,255,0.55); }
    .form-card { background: #fff; border-radius: 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.1); padding: 40px; }
    .form-label { font-weight: 600; font-size: .82rem; color: #374151; text-transform: uppercase; letter-spacing: .4px; }
    .form-control, .form-select { border-radius: 10px !important; border: 1.5px solid #e5e7eb; padding: 11px 14px; font-size: .9rem; transition: border-color .2s; }
    .form-control:focus, .form-select:focus { border-color: #f59e0b !important; box-shadow: 0 0 0 3px rgba(245,158,11,.15) !important; }
    .btn-enviar { background: #f59e0b; color: #0f172a; border: none; border-radius: 12px; font-weight: 700; padding: 13px; font-size: .95rem; width: 100%; transition: all .2s; }
    .btn-enviar:hover { background: #d97706; color: #fff; transform: translateY(-1px); }
    .paso { width: 40px; height: 40px; border-radius: 50%; background: #0f172a; color: #f59e0b; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .9rem; flex-shrink: 0; }
    .paso-texto h6 { font-weight: 700; font-size: .88rem; color: #0f172a; margin-bottom: 2px; }
    .paso-texto p { font-size: .8rem; color: #94a3b8; margin: 0; }
    .beneficio i { color: #f59e0b; font-size: 1.1rem; }
    .alert-success-custom { background: linear-gradient(135deg,#d1fae5,#a7f3d0); border: none; border-radius: 14px; padding: 20px 24px; color: #065f46; font-weight: 600; }
</style>
@endpush

@section('content')

<div class="page-hero text-center">
    <div class="container">
        <span style="background:#f59e0b;color:#0f172a;font-size:.72rem;font-weight:700;padding:4px 14px;border-radius:50px;" class="d-inline-block mb-3">Matrículas Abiertas 2026</span>
        <h1 class="display-5 mt-2">Formulario de Inscripción</h1>
        <p class="lead">Completa tus datos y nos pondremos en contacto contigo</p>
    </div>
</div>

<section class="py-5" style="background:#f8fafc">
    <div class="container">
        <div class="row g-5 align-items-start">

            {{-- Formulario --}}
            <div class="col-lg-7">
                <div class="form-card">
                    <h4 class="fw-bold mb-1" style="color:#0f172a">Datos de Inscripción</h4>
                    <p class="text-muted mb-4" style="font-size:.85rem">Todos los campos con * son obligatorios</p>

                    @if(session('enviado'))
                        <div class="alert-success-custom mb-4">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            ¡Inscripción recibida! Te contactaremos en menos de 24 horas.
                        </div>
                    @endif

                    <form action="{{ route('inscripcion.enviar') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre completo *</label>
                                <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
                                       placeholder="Tu nombre y apellido"
                                       value="{{ old('nombre', Auth::user()->name) }}" required>
                                @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">DNI / Documento</label>
                                <input type="text" name="dni" class="form-control" placeholder="Número de documento" value="{{ old('dni') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Correo electrónico *</label>
                                <input type="email" name="correo" class="form-control @error('correo') is-invalid @enderror"
                                       placeholder="tu@correo.com"
                                       value="{{ old('correo', Auth::user()->email) }}" required>
                                @error('correo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Celular *</label>
                                <input type="tel" name="celular" class="form-control @error('celular') is-invalid @enderror"
                                       placeholder="999 999 999" value="{{ old('celular') }}" required>
                                @error('celular') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Curso de interés *</label>
                                <select name="curso" class="form-select @error('curso') is-invalid @enderror" required>
                                    <option value="">— Selecciona un curso —</option>
                                    <option value="matematica" {{ old('curso')=='matematica' ? 'selected' : '' }}>Matemática Avanzada</option>
                                    <option value="comunicacion" {{ old('curso')=='comunicacion' ? 'selected' : '' }}>Comunicación y Redacción</option>
                                    <option value="ciencias" {{ old('curso')=='ciencias' ? 'selected' : '' }}>Física y Química</option>
                                    <option value="ingles" {{ old('curso')=='ingles' ? 'selected' : '' }}>Inglés Intensivo</option>
                                    <option value="computacion" {{ old('curso')=='computacion' ? 'selected' : '' }}>Computación e Informática</option>
                                    <option value="historia" {{ old('curso')=='historia' ? 'selected' : '' }}>Historia y Geografía</option>
                                </select>
                                @error('curso') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Turno preferido</label>
                                <select name="turno" class="form-select">
                                    <option value="">— Selecciona —</option>
                                    <option value="manana">Mañana (7am - 12pm)</option>
                                    <option value="tarde">Tarde (12pm - 6pm)</option>
                                    <option value="noche">Noche (6pm - 10pm)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Grado / Nivel</label>
                                <select name="nivel" class="form-select">
                                    <option value="">— Selecciona —</option>
                                    <option value="basico">Básico</option>
                                    <option value="intermedio">Intermedio</option>
                                    <option value="avanzado">Avanzado</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Mensaje adicional</label>
                                <textarea name="mensaje" class="form-control" rows="3"
                                          placeholder="¿Tienes alguna consulta o comentario?">{{ old('mensaje') }}</textarea>
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" class="btn-enviar">
                                    <i class="bi bi-send me-2"></i>Enviar Inscripción
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Info lateral --}}
            <div class="col-lg-5">
                <div class="mb-4 p-4 rounded-4" style="background:#fff;box-shadow:0 4px 20px rgba(0,0,0,0.06)">
                    <h6 class="fw-bold mb-3" style="color:#0f172a"><i class="bi bi-list-check me-2 text-warning"></i>Proceso de Inscripción</h6>
                    <div class="d-flex gap-3 mb-3">
                        <div class="paso">1</div>
                        <div class="paso-texto">
                            <h6>Llena el formulario</h6>
                            <p>Completa todos tus datos personales y el curso de interés.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <div class="paso">2</div>
                        <div class="paso-texto">
                            <h6>Recibe confirmación</h6>
                            <p>Te contactamos en menos de 24 horas con los detalles.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <div class="paso">3</div>
                        <div class="paso-texto">
                            <h6>Realiza el pago</h6>
                            <p>Elige el plan de pago que mejor se adapte a ti.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <div class="paso">4</div>
                        <div class="paso-texto">
                            <h6>¡Empieza a aprender!</h6>
                            <p>Accede a clases, materiales y biblioteca digital.</p>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-4" style="background:linear-gradient(135deg,#0f172a,#1e3a5f)">
                    <h6 class="fw-bold text-white mb-3"><i class="bi bi-gift me-2" style="color:#f59e0b"></i>Beneficios</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex gap-2 align-items-start mb-2 beneficio">
                            <i class="bi bi-check-circle-fill mt-1"></i>
                            <span style="color:rgba(255,255,255,.7);font-size:.85rem">Acceso a la biblioteca virtual</span>
                        </li>
                        <li class="d-flex gap-2 align-items-start mb-2 beneficio">
                            <i class="bi bi-check-circle-fill mt-1"></i>
                            <span style="color:rgba(255,255,255,.7);font-size:.85rem">Material didáctico incluido</span>
                        </li>
                        <li class="d-flex gap-2 align-items-start mb-2 beneficio">
                            <i class="bi bi-check-circle-fill mt-1"></i>
                            <span style="color:rgba(255,255,255,.7);font-size:.85rem">Certificado de finalización</span>
                        </li>
                        <li class="d-flex gap-2 align-items-start beneficio">
                            <i class="bi bi-check-circle-fill mt-1"></i>
                            <span style="color:rgba(255,255,255,.7);font-size:.85rem">Tutoría personalizada</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
