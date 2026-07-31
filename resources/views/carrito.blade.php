@extends('layouts.academia')

@push('styles')
<style>
    .page-hero { background: linear-gradient(135deg,#0f172a,#1e3a5f); padding: 120px 0 60px; }
    .page-hero h1 { font-weight: 800; color: #fff; }

    .btn-inicio   { background:#6c757d; color:#fff; border:none; border-radius:8px; padding:8px 18px; font-size:.84rem; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:6px; }
    .btn-tienda   { background:#0d6efd; color:#fff; border:none; border-radius:8px; padding:8px 18px; font-size:.84rem; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:6px; }
    .btn-vaciar   { background:transparent; color:#dc3545; border:1px solid #dc3545; border-radius:8px; padding:7px 16px; font-size:.82rem; font-weight:600; cursor:pointer; }
    .btn-vaciar:hover { background:#dc3545; color:#fff; }

    /* Tabla */
    .cart-table   { width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 2px 12px rgba(0,0,0,.07); }
    .cart-table th{ background:#1e293b; color:#fff; padding:13px 16px; font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.5px; }
    .cart-table td{ padding:14px 16px; border-bottom:1px solid #f1f5f9; font-size:.88rem; color:#0f172a; }
    .cart-table tr:last-child td { border-bottom:none; }
    .btn-eliminar { background:#dc3545; color:#fff; border:none; border-radius:6px; padding:5px 14px; font-size:.78rem; font-weight:600; cursor:pointer; }
    .btn-eliminar:hover { background:#b91c1c; }

    /* Total */
    .total-line { text-align:right; padding:14px 4px; font-size:1.3rem; font-weight:800; color:#0f172a; }

    /* PayPal section */
    .paypal-box   { background:#fff; border:1px solid #e5e7eb; border-radius:14px; padding:24px; box-shadow:0 2px 12px rgba(0,0,0,.06); }
    .paypal-title { font-size:1rem; font-weight:700; text-align:center; color:#0f172a; margin-bottom:18px; }
    #paypal-button-container { min-height:50px; }
    .paypal-dev   { text-align:center; margin-top:10px; font-size:.7rem; color:#94a3b8; }

    /* Mini form */
    .mini-form    { background:#f8fafc; border:1px solid #e5e7eb; border-radius:12px; padding:18px; margin-bottom:18px; }
    .mini-form label { font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.3px; color:#374151; display:block; margin-bottom:4px; }
    .mini-form input, .mini-form select { width:100%; border:1.5px solid #d1d5db; border-radius:8px; padding:9px 12px; font-family:'Poppins',sans-serif; font-size:.84rem; color:#0f172a; margin-bottom:12px; }
    .mini-form input:focus, .mini-form select:focus { border-color:#f59e0b; outline:none; }
    .mini-form input:last-child, .mini-form select:last-child { margin-bottom:0; }

    .empty-state { text-align:center; padding:64px 24px; background:#fff; border-radius:16px; box-shadow:0 2px 12px rgba(0,0,0,.07); }
    .empty-state i { font-size:4rem; color:#cbd5e1; }
</style>
@endpush

@section('content')

<div class="page-hero text-center">
    <div class="container">
        <h1 class="h2"><i class="bi bi-cart3 me-2"></i>Carrito de Compras</h1>
    </div>
</div>

<section class="py-5" style="background:#f8fafc">
    <div class="container">

        @if(session('info'))
            <div class="alert alert-info border-0 rounded-3 mb-4">{{ session('info') }}</div>
        @endif

        @if(empty($carrito))

            <div class="empty-state">
                <i class="bi bi-cart-x d-block mb-3"></i>
                <h5 class="fw-bold text-muted">Tu carrito está vacío</h5>
                <p class="text-muted mb-4" style="font-size:.88rem">Explora nuestros cursos y agrega los que te interesen.</p>
                <a href="{{ route('cursos') }}" class="btn btn-dark rounded-pill px-4">
                    <i class="bi bi-arrow-left me-1"></i>Ver cursos
                </a>
            </div>

        @else

            {{-- Botones superiores --}}
            <div class="d-flex gap-2 mb-4">
                <a href="{{ route('inicio') }}" class="btn-inicio"><i class="bi bi-house"></i> Inicio</a>
                <a href="{{ route('cursos') }}" class="btn-tienda"><i class="bi bi-grid"></i> Volver a la Tienda</a>
            </div>

            {{-- Tabla del carrito --}}
            <div style="overflow-x:auto" class="mb-3">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="text-center">Precio</th>
                            <th class="text-center">Cantidad</th>
                            <th class="text-center">Subtotal</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($carrito as $slug => $item)
                        <tr>
                            <td style="font-weight:600">{{ $item['nombre'] }}</td>
                            <td class="text-center">S/. {{ number_format($item['precio'],2) }}</td>
                            <td class="text-center">1</td>
                            <td class="text-center font-weight:700">S/. {{ number_format($item['precio'],2) }}</td>
                            <td class="text-center">
                                <form method="POST" action="{{ route('carrito.remove', $slug) }}" style="display:inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-eliminar">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Total + vaciar --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <form method="POST" action="{{ route('carrito.clear') }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-vaciar">
                        <i class="bi bi-trash3 me-1"></i>Vaciar carrito
                    </button>
                </form>
                <div class="total-line">
                    Total: <span style="color:#0f172a">S/. {{ number_format($total,2) }}</span>
                </div>
            </div>

            {{-- Sección de pago --}}
            @auth

            <form method="POST" action="{{ route('carrito.process') }}" id="pago-form">
                @csrf
                <input type="hidden" name="pago"            value="PayPal">
                <input type="hidden" name="paypal_order_id" id="paypal_order_id">
                <input type="hidden" name="paypal_payer"    id="paypal_payer">
                <input type="hidden" name="nombre"          id="h_nombre">
                <input type="hidden" name="correo"          value="{{ Auth::user()->email }}">
                <input type="hidden" name="celular"         id="h_celular">
                <input type="hidden" name="turno"           id="h_turno">
            </form>

            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">

                    <div class="paypal-box">
                        <p class="paypal-title">Pagar con PayPal</p>

                        {{-- Datos rápidos --}}
                        <div class="mini-form">
                            <label>Nombre completo</label>
                            <input type="text" id="f_nombre" placeholder="Tu nombre completo"
                                   value="{{ Auth::user()->name }}" required>
                            <label>Celular</label>
                            <input type="text" id="f_celular" placeholder="987 654 321" required>
                            <label>Turno preferido</label>
                            <select id="f_turno" required>
                                <option value="">-- Selecciona --</option>
                                <option value="Mañana">Mañana</option>
                                <option value="Tarde">Tarde</option>
                                <option value="Noche">Noche</option>
                            </select>
                        </div>

                        <div id="paypal-loading" class="text-center py-3">
                            <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
                            <span class="ms-2" style="font-size:.8rem;color:#94a3b8">Cargando métodos de pago...</span>
                        </div>

                        <div id="paypal-button-container"></div>

                        <p class="paypal-dev">Desarrollado por <strong>PayPal</strong></p>
                    </div>

                </div>
            </div>

            @else
            <div class="text-center py-4">
                <a href="{{ route('login') }}" class="btn btn-warning fw-bold px-5 rounded-pill">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Inicia sesión para pagar
                </a>
            </div>
            @endauth

        @endif
    </div>
</section>

@endsection

@push('scripts')
<script>
(function () {
    var container = document.getElementById('paypal-button-container');
    var loading   = document.getElementById('paypal-loading');
    if (!container) return;

    var totalUSD = "{{ !empty($total) && $total > 0 ? number_format($total / 3.7, 2, '.', '') : '1.00' }}";

    var s = document.createElement('script');
    s.src = 'https://www.paypal.com/sdk/js?client-id=AS8dEdC2fk3CfFQ0vIXjXsUL_PG5KKE6xL-b_f4XPvRBOiL0rMcP99HAb6Hs09lBd5tKF57J9qlGVTaW&currency=USD&enable-funding=card&disable-funding=venmo,paylater';

    s.onload = function () {
        if (loading) loading.style.display = 'none';

        paypal.Buttons({
            style: { layout: 'vertical', color: 'gold', shape: 'rect', label: 'pay', height: 50 },

            createOrder: function (data, actions) {
                var nombre  = (document.getElementById('f_nombre')  || {}).value || '';
                var celular = (document.getElementById('f_celular') || {}).value || '';
                var turno   = (document.getElementById('f_turno')   || {}).value || '';
                nombre = nombre.trim(); celular = celular.trim();
                if (!nombre || !celular || !turno) {
                    alert('Completa nombre, celular y turno antes de pagar.');
                    return;
                }
                document.getElementById('h_nombre').value  = nombre;
                document.getElementById('h_celular').value = celular;
                document.getElementById('h_turno').value   = turno;
                return actions.order.create({
                    purchase_units: [{ description: 'Cursos Academia Triunfadores', amount: { currency_code: 'USD', value: totalUSD } }]
                });
            },

            onApprove: function (data, actions) {
                return actions.order.capture().then(function (details) {
                    document.getElementById('paypal_order_id').value = details.id;
                    document.getElementById('paypal_payer').value    = details.payer.email_address;
                    document.getElementById('pago-form').submit();
                });
            },

            onCancel: function () { /* usuario cerró el popup, no hacer nada */ },

            onError: function (err) {
                console.error('PayPal error:', err);
            }

        }).render('#paypal-button-container');
    };

    s.onerror = function () {
        if (loading) loading.style.display = 'none';
        container.innerHTML = '<p style="color:#dc2626;font-size:.8rem;text-align:center">No se pudo conectar con PayPal. Verifica tu internet.</p>';
    };

    document.body.appendChild(s);
})();
</script>
@endpush
