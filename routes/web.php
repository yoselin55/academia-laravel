<?php

use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\InscripcionAdminController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/',            fn() => view('inicio'))->name('inicio');
Route::get('/nosotros',    fn() => view('nosotros'))->name('nosotros');
Route::get('/cursos',      fn() => view('cursos'))->name('cursos');
Route::get('/docentes',    fn() => view('docentes'))->name('docentes');
Route::get('/biblioteca',  fn() => view('biblioteca'))->name('biblioteca');
Route::get('/inscripcion', fn() => view('inscripcion'))->name('inscripcion')->middleware('auth');
Route::post('/inscripcion', function(\Illuminate\Http\Request $req) {
    $req->validate(['nombre' => 'required', 'correo' => 'required|email', 'celular' => 'required', 'curso' => 'required']);
    \App\Models\Inscripcion::create([
        'user_id'  => auth()->id(),
        'nombre'   => $req->nombre,
        'dni'      => $req->dni,
        'correo'   => $req->correo,
        'celular'  => $req->celular,
        'curso'    => $req->curso,
        'turno'    => $req->turno,
        'nivel'    => $req->nivel,
        'mensaje'  => $req->mensaje,
    ]);
    return back()->with('enviado', true);
})->name('inscripcion.enviar')->middleware('auth');
// Carrito (ver carrito es público, agregar requiere auth)
Route::get('/carrito',           [CartController::class, 'index'])->name('carrito.index');
Route::post('/carrito/{slug}',   [CartController::class, 'add'])->name('carrito.add')->middleware('auth');
Route::delete('/carrito/{slug}', [CartController::class, 'remove'])->name('carrito.remove')->middleware('auth');
Route::delete('/carrito',        [CartController::class, 'clear'])->name('carrito.clear')->middleware('auth');
Route::get('/checkout',          [CartController::class, 'checkout'])->name('carrito.checkout')->middleware('auth');
Route::post('/checkout',         [CartController::class, 'processCheckout'])->name('carrito.process')->middleware('auth');

Route::get('/blog',     fn() => view('blog'))->name('blog');
Route::get('/blog/{slug}', function ($slug) {
    $permitidos = ['algebra-rapido','vocabulario-ingles','herramientas-digitales','ensayo-academico','fisica-newton','fechas-historicas','guia-algebra','guia-horario','guia-servidor','guia-comprension'];
    if (!in_array($slug, $permitidos)) abort(404);
    return view('blog-articulo', ['slug' => $slug]);
})->name('blog.show');
Route::get('/contacto', fn() => view('contacto'))->name('contacto');
Route::post('/contacto', function(\Illuminate\Http\Request $req) {
    return back()->with('enviado', true);
})->name('contacto.enviar');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Solo administradores
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/inscripciones',              [InscripcionAdminController::class, 'index'])->name('inscripciones');
    Route::delete('/inscripciones/{inscripcion}', [InscripcionAdminController::class, 'destroy'])->name('inscripciones.destroy');
    Route::get('/admins',                     [AdminUserController::class, 'index'])->name('admins');
    Route::post('/admins',                    [AdminUserController::class, 'store'])->name('admins.store');
    Route::delete('/admins/{user}',           [AdminUserController::class, 'destroy'])->name('admins.destroy');
});

require __DIR__.'/auth.php';
