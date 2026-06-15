<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    protected $table = 'inscripciones';
    protected $fillable = ['user_id','nombre','dni','correo','celular','curso','turno','nivel','mensaje'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function nombreCurso(string $slug): string
    {
        return match($slug) {
            'matematica'   => 'Matemática Avanzada',
            'comunicacion' => 'Comunicación y Redacción',
            'ciencias'     => 'Física y Química',
            'ingles'       => 'Inglés Intensivo',
            'computacion'  => 'Computación e Informática',
            'historia'     => 'Historia y Geografía',
            default        => ucfirst($slug),
        };
    }
}
