<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AlumnoController extends Controller
{
    public function index()
    {
        $alumnos = Alumno::latest()->paginate(10);
        return view('alumnos.index', compact('alumnos'));
    }

    public function create()
    {
        return view('alumnos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'           => 'required|string|max:100',
            'apellido'         => 'required|string|max:100',
            'email'            => 'required|email|unique:alumnos,email',
            'telefono'         => 'nullable|string|max:20',
            'curso'            => 'required|string|max:100',
            'estado'           => 'required|in:activo,inactivo',
            'foto'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('fotos/alumnos'), $filename);
            $data['foto'] = $filename;
        }

        Alumno::create($data);

        return redirect()->route('alumnos.index')->with('success', 'Alumno registrado correctamente.');
    }

    public function show(Alumno $alumno)
    {
        return view('alumnos.show', compact('alumno'));
    }

    public function edit(Alumno $alumno)
    {
        return view('alumnos.edit', compact('alumno'));
    }

    public function update(Request $request, Alumno $alumno)
    {
        $data = $request->validate([
            'nombre'           => 'required|string|max:100',
            'apellido'         => 'required|string|max:100',
            'email'            => 'required|email|unique:alumnos,email,' . $alumno->id,
            'telefono'         => 'nullable|string|max:20',
            'curso'            => 'required|string|max:100',
            'estado'           => 'required|in:activo,inactivo',
            'foto'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($alumno->foto && file_exists(public_path('fotos/alumnos/' . $alumno->foto))) {
                unlink(public_path('fotos/alumnos/' . $alumno->foto));
            }
            $file = $request->file('foto');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('fotos/alumnos'), $filename);
            $data['foto'] = $filename;
        } else {
            unset($data['foto']);
        }

        $alumno->update($data);

        return redirect()->route('alumnos.index')->with('success', 'Alumno actualizado correctamente.');
    }

    public function destroy(Alumno $alumno)
    {
        if ($alumno->foto && file_exists(public_path('fotos/alumnos/' . $alumno->foto))) {
            unlink(public_path('fotos/alumnos/' . $alumno->foto));
        }
        $alumno->delete();
        return redirect()->route('alumnos.index')->with('success', 'Alumno eliminado correctamente.');
    }
}
