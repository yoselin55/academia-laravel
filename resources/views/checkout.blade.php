@extends('layouts.academia')

@push('styles')
<style>
    .page-hero { background: linear-gradient(135deg,#0f172a,#1e3a5f); padding: 120px 0 60px; }
    .page-hero h1 { font-weight: 800; color: #fff; }

    /* Tabla del carrito */
    .checkout-table { width: 100%; border-collapse: collapse; }
    .checkout-table th { background: #0f172a; color: #fff; padding: 14px 18px; font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; }
    .checkout-table td { padding: 16px 18px; border-bottom: 1px solid #f1f5f9; font-size: .88rem; color: #0f172a; background: #fff; }
    .checkout-table tr:last-child td { border-bottom: none; }
    .precio-cell { font-weight: 700; color: #0f172a; white-space: nowrap; }

    /* Cards */
    .section-card { background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,.07); overflow: hidden; margin-bottom: 20px; }
    .section-header { background: #0f172a; color: #fff; padding: 16px 22px; font-weight: 700; font-size: .9rem; display: flex; align-items: center; gap: 10px; }
    .section-header i { color: #f59e0b; }
    .section-body { padding: 22px; }

    /* Form */
    .form-label { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; color: #374151; margin-bottom: 5px; display: block; }
    .form-control, .form-select { border-radius: 10px; border: 1.5px solid #e5e7eb; padding: 10px 14px; font-size: .88rem; width: 100%; font-family: 'Poppins',sans-serif; }
    .form-control:focus, .form-select:focus { border-color: #f59e0b; outline: none; box-shadow: 0 0 0 3px rgba(245,158,11,.15); }

    /* Total card */
    .total-card { background: #0f172a; border-radius: 16px; padding: 24px; color: #fff; }
    .total-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,.08); font-size: .83rem; }
    .total-row:last-of-type { border-bottom: none; }
    .total-final { font-size: 1.5rem; font-weight: 800; color: #f59e0b; }

    /* PayPal section */
    .paypal-section { background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,.07); padding: 24px; }
    .paypal-section h6 { font-weight: 700; color: #0f172a; font-size: .95rem; margin-bottom: 16px; text-align: center; }
    #paypal-button-container { min-height: 55px; }
    .paypal-secure { text-align: center; margin-top: 12px; font-size: .72rem; color: #94a3b8; }
    .paypal-secure i { color: #22c55e; }

    /* Badge de categoría */
    .cat-badge { font-size: .68rem; font-weight: 700; padding: 2px 9px; border-radius: 50px; background: #fef3c7; color: #92400e; }
</style>
@endpush

@section('content')

<div class="page-hero text-center">
    <div class="container">
        <h1 class="h2"><i class="bi bi-bag-check me-2"></i>Finalizar compra</h1>
        <p style="color:rgba(255,255,255,.5)">Revisa tu pedido y completa el pago</p>
    </div>
</div>

<section class="py-5" style="background:#f8fafc">
    <div class="container">

        <form method="POST" action="{{ route('carrito.process') }}" id="checkout-form">
        @csrf
        <input type="hidden" name="pago" value="PayPal">
        <input type="hidden" name="paypal_order_id" id="paypal_order_id">
        <input type="hidden" name="paypal_payer"    id="paypal_payer">

        <div class="row g-4 align-items-start">

            {{-- COLUMNA IZQUIERDA --}}
            <div class="col-lg-7">

                {{-- Tabla de cursos --}}
                <div class="section-card">
                    <div class="section-header">
                        <i class="bi bi-cart3"></i> Cursos seleccionados
                    </div>
                    <div style="overflow-x:auto">
                        <table class="checkout-table">
                            <thead>
                                <tr>
                                    <th>Curso</th>
                                    <th>Categoría</th>
                                    <th>Duración</th>
                                    <th class="text-end">Precio</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($carrito as $item)
                                <tr>
                                    <td style="font-weight:600">{{ $item['nombre'] }}</td>
                                    <td><span class="cat-badge">{{ $item['categoria'] }}</span></td>
                                    <td style="color:#64748b">{{ $item['duracion'] }}</td>
                                    <td class="precio-cell text-end">S/. {{ number_format($item['precio'],2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Datos personales --}}
                <div class="section-card">
                    <div class="section-header">
                        <i class="bi bi-person-fill"></i> Datos personales
                    </div>
                    <div class="section-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Nombre completo</label>
                                <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
                                       value="{{ old('nombre', Auth::user()->name) }}" required>
                                @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Correo electrónico</label>
                                <input type="email" name="correo" class="form-control @error('correo') is-invalid @enderror"
                                       value="{{ old('correo', Auth::user()->email) }}" required>
                                @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Celular</label>
                                <input type="text" name="celular" class="form-control @error('celular') is-invalid @enderror"
                                       value="{{ old('celular') }}" placeholder="987 654 321" required>
                                @error('celular')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Turno preferido</label>
                                <select name="turno" class="form-select @error('turno') is-invalid @enderror" required>
                                    <option value="">-- Selecciona --</option>
                                    <option value="Mañana" {{ old('turno')==='Mañana'?'selected':'' }}>Mañana</option>
                                    <option value="Tarde"  {{ old('turno')==='Tarde' ?'selected':'' }}>Tarde</option>
                                    <option value="Noche"  {{ old('turno')==='Noche' ?'selected':'' }}>Noche</option>
                                </select>
                                @error('turno')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- COLUMNA DERECHA --}}
            <div class="col-lg-5">

                {{-- Resumen total --}}
                <div class="total-card mb-4">
                    <p style="color:#f59e0b;font-weight:700;font-size:.82rem;margin-bottom:14px">
                        <i class="bi bi-receipt me-1"></i>RESUMEN DEL PEDIDO
                    </p>

                    @foreach($carrito as $item)
                    <div class="total-row">
                        <span style="color:rgba(255,255,255,.7)">{{ $item['nombre'] }}</span>
                        <span style="font-weight:600">S/. {{ $item['precio'] }}</span>
                    </div>
                    @endforeach

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span style="color:rgba(255,255,255,.5);font-size:.85rem">Total a pagar</span>
                        <span class="total-final">S/. {{ number_format($total,2) }}</span>
                    </div>
                </div>

                {{-- Botones PayPal --}}
                <div class="paypal-section">
                    <h6><i class="bi bi-credit-card-2-front me-2" style="color:#003087"></i>Selecciona tu método de pago</h6>

                    <div id="paypal-button-container"></div>

                    <div id="paypal-loading" class="text-center py-3">
                        <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
                        <span class="ms-2" style="font-size:.8rem;color:#94a3b8">Cargando métodos de pago...</span>
                    </div>

                    <div id="paypal-error" class="alert alert-danger mt-3 d-none" style="font-size:.82rem">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Error al cargar PayPal. Verifica tu conexión.
                    </div>

                    <p class="paypal-secure">
                        <i class="bi bi-shield-check"></i> Pago 100% seguro · Sandbox (modo prueba)
                    </p>
                </div>

                <div class="text-center mt-3">
                    <a href="{{ route('carrito.index') }}" style="font-size:.8rem;color:#94a3b8;text-decoration:none">
                        <i class="bi bi-arrow-left me-1"></i>Volver al carrito
                    </a>
                </div>

            </div>
        </div>
        </form>

    </div>
</section>

@endsection

@push('scripts')
<script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_CLIENT_ID') }}&currency=USD&enable-funding=card&disable-funding=venmo,paylater"></script>
<script>
    var totalUSD = "{{ number_format($total / 3.7, 2, '.', '') }}";

    document.getElementById('paypal-loading').style.display = 'none';

    paypal.Buttons({
        style: {
            layout : 'vertical',
            color  : 'gold',
            shape  : 'rect',
            label  : 'pay',
            height : 48
        },

        createOrder: function(data, actions) {
            var nombre  = document.querySelector('[name="nombre"]').value.trim();
            var correo  = document.querySelector('[name="correo"]').value.trim();
            var celular = document.querySelector('[name="celular"]').value.trim();
            var turno   = document.querySelector('[name="turno"]').value;

            if (!nombre || !correo || !celular || !turno) {
                alert('⚠️ Completa todos tus datos personales antes de pagar.');
                return;
            }

            return actions.order.create({
                purchase_units: [{
                    description: 'Cursos - Academia Triunfadores',
                    amount: {
                        currency_code: 'USD',
                        value: totalUSD
                    }
                }]
            });
        },

        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                document.getElementById('paypal_order_id').value = details.id;
                document.getElementById('paypal_payer').value    = details.payer.email_address;
                document.getElementById('checkout-form').submit();
            });
        },

        onError: function(err) {
            document.getElementById('paypal-error').classList.remove('d-none');
            console.error('PayPal error:', err);
        }

    }).render('#paypal-button-container');
</script>
@endpush
