<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscripcion;

class CartController extends Controller
{
    private static array $cursos = [
        'matematica'  => ['nombre' => 'Matemática Avanzada',       'precio' => 150, 'categoria' => 'Ciencias',      'duracion' => '3 meses'],
        'comunicacion'=> ['nombre' => 'Comunicación y Redacción',  'precio' => 120, 'categoria' => 'Humanidades',   'duracion' => '2 meses'],
        'ciencias'    => ['nombre' => 'Física y Química',           'precio' => 140, 'categoria' => 'Ciencias',      'duracion' => '4 meses'],
        'ingles'      => ['nombre' => 'Inglés Intensivo',           'precio' => 180, 'categoria' => 'Idiomas',       'duracion' => '6 meses'],
        'computacion' => ['nombre' => 'Computación e Informática',  'precio' => 160, 'categoria' => 'Tecnología',    'duracion' => '3 meses'],
        'historia'    => ['nombre' => 'Historia y Geografía',       'precio' => 110, 'categoria' => 'Humanidades',   'duracion' => '2 meses'],
    ];

    public static function catalogo(): array
    {
        return self::$cursos;
    }

    public function index()
    {
        $carrito = session('carrito', []);
        $total   = collect($carrito)->sum('precio');
        return view('carrito', compact('carrito', 'total'));
    }

    public function add(string $slug)
    {
        if (!array_key_exists($slug, self::$cursos)) {
            return back()->with('error', 'Curso no encontrado.');
        }

        $carrito = session('carrito', []);

        if (isset($carrito[$slug])) {
            return back()->with('info', 'Ese curso ya está en tu carrito.');
        }

        $carrito[$slug] = array_merge(['slug' => $slug], self::$cursos[$slug]);
        session(['carrito' => $carrito]);

        return back()->with('cart_added', self::$cursos[$slug]['nombre']);
    }

    public function remove(string $slug)
    {
        $carrito = session('carrito', []);
        unset($carrito[$slug]);
        session(['carrito' => $carrito]);

        return back()->with('info', 'Curso eliminado del carrito.');
    }

    public function clear()
    {
        session()->forget('carrito');
        return back()->with('info', 'Carrito vaciado.');
    }

    public function checkout()
    {
        $carrito = session('carrito', []);
        if (empty($carrito)) {
            return redirect()->route('cursos')->with('info', 'Tu carrito está vacío.');
        }
        $total = collect($carrito)->sum('precio');
        return view('checkout', compact('carrito', 'total'));
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'nombre'   => 'required|string|max:100',
            'correo'   => 'required|email',
            'celular'  => 'required|string|max:15',
            'turno'    => 'required|in:Mañana,Tarde,Noche',
            'pago'     => 'required|in:PayPal,Yape,Plin,Tarjeta,Efectivo',
        ]);

        $carrito = session('carrito', []);
        if (empty($carrito)) {
            return redirect()->route('cursos');
        }

        foreach ($carrito as $slug => $item) {
            $detallePago = 'Pago: ' . $request->pago . ' | Total: S/. ' . collect($carrito)->sum('precio');
            if ($request->paypal_order_id) {
                $detallePago .= ' | PayPal Order: ' . $request->paypal_order_id;
            }

            Inscripcion::create([
                'user_id' => auth()->id(),
                'nombre'  => $request->nombre,
                'correo'  => $request->correo,
                'celular' => $request->celular,
                'curso'   => $slug,
                'turno'   => $request->turno,
                'mensaje' => $detallePago,
            ]);
        }

        $resumen = $carrito;
        $total   = collect($carrito)->sum('precio');
        $pago    = $request->pago;

        session()->forget('carrito');

        return view('checkout-confirmacion', compact('resumen', 'total', 'pago', 'request'));
    }
}
