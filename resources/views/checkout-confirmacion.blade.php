@extends('layouts.academia')

@push('styles')
<style>
    .page-hero { background: linear-gradient(135deg,#0f172a,#1e3a5f); padding: 120px 0 60px; }
    .confirm-card { background: #fff; border-radius: 20px; box-shadow: 0 8px 40px rgba(0,0,0,0.10); max-width: 580px; margin: 0 auto; overflow: hidden; }
    .confirm-header { background: linear-gradient(135deg,#16a34a,#15803d); padding: 40px; text-align: center; }
    .confirm-icon { font-size: 3.5rem; color: #fff; }
    .confirm-body { padding: 36px; }
    .curso-pill { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; border-radius: 50px; font-size: .8rem; font-weight: 600; padding: 5px 14px; display: inline-block; margin: 3px; }
    .btn-home { background: #0f172a; color: #fff; border: none; border-radius: 50px; font-weight: 700; padding: 11px 28px; text-decoration: none; transition: all .2s; }
    .btn-home:hover { background: #f59e0b; color: #0f172a; }
</style>
@endpush

@section('content')

<div class="page-hero"></div>

<section class="py-5" style="background:#f8fafc">
    <div class="container py-3">
        <div class="confirm-card">

            <div class="confirm-header">
                <div class="confirm-icon mb-3"><i class="bi bi-check-circle-fill"></i></div>
                <h4 class="text-white fw-800 mb-1">¡Pago exitoso!</h4>
                <p style="color:rgba(255,255,255,.7);font-size:.88rem;margin:0">
                    Tu inscripción fue registrada correctamente
                </p>
            </div>

            <div class="confirm-body">

                <div class="mb-4 p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0">
                    <div class="row g-2" style="font-size:.85rem">
                        <div class="col-6">
                            <span style="color:#94a3b8">Nombre</span><br>
                            <strong>{{ $request->nombre }}</strong>
                        </div>
                        <div class="col-6">
                            <span style="color:#94a3b8">Correo</span><br>
                            <strong>{{ $request->correo }}</strong>
                        </div>
                        <div class="col-6 mt-2">
                            <span style="color:#94a3b8">Método de pago</span><br>
                            <strong>{{ $pago }}</strong>
                        </div>
                        <div class="col-6 mt-2">
                            <span style="color:#94a3b8">Total pagado</span><br>
                            <strong style="color:#f59e0b;font-size:1.05rem">S/. {{ number_format($total, 2) }}</strong>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="fw-600 mb-2" style="font-size:.85rem;color:#374151">Cursos adquiridos:</p>
                    @foreach($resumen as $item)
                        <span class="curso-pill">{{ $item['nombre'] }}</span>
                    @endforeach
                </div>

                <p class="text-muted mb-4" style="font-size:.83rem">
                    <i class="bi bi-envelope me-1"></i>
                    Recibirás un correo de confirmación en <strong>{{ $request->correo }}</strong> con los detalles de tu inscripción.
                </p>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('inicio') }}" class="btn-home">
                        <i class="bi bi-house me-1"></i>Ir al inicio
                    </a>
                    <a href="{{ route('cursos') }}" class="btn btn-outline-secondary rounded-pill" style="font-size:.85rem">
                        Ver más cursos
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
