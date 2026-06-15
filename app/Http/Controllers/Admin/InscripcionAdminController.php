<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inscripcion;
use Illuminate\Http\Request;

class InscripcionAdminController extends Controller
{
    public function index()
    {
        $inscripciones = Inscripcion::with('user')->latest()->get();
        $porCurso = $inscripciones->groupBy('curso');
        return view('admin.inscripciones', compact('inscripciones', 'porCurso'));
    }

    public function destroy(Inscripcion $inscripcion)
    {
        $inscripcion->delete();
        return back()->with('ok', 'Inscripción eliminada.');
    }
}
