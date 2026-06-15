@extends('layouts.academia')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/galeria.css') }}">
@endpush

@section('content')

    <div class="mt-5 pt-3">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15607.85767740747!2d-77.04087774164717!3d-12.045969111050725!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9105c8b5d5aa7eb1%3A0x16061e0b481e22aa!2sPlaza%20Mayor%20de%20Lima!5e0!3m2!1ses-419!2spe!4v1776739411224!5m2!1ses-419!2spe"
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-4">

                @if(session('enviado'))
                    <div class="alert alert-success">¡Mensaje enviado correctamente!</div>
                @endif

                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Contáctanos</h5>
                        <form action="{{ route('contacto.enviar') }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label mb-1">Apellidos y Nombres</label>
                                <input type="text" class="form-control" placeholder="Ingresa tus nombres" name="nombres" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label mb-1">Dirección</label>
                                <input type="text" class="form-control" placeholder="Ingresa tu dirección" name="direccion">
                            </div>
                            <div class="mb-2">
                                <label class="form-label mb-1">Correo</label>
                                <input type="email" class="form-control" placeholder="Ingresa tu correo" name="correo" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label mb-1">Comentarios</label>
                                <textarea name="comentarios" rows="3" class="form-control"></textarea>
                            </div>
                            <button type="submit" class="btn btn-dark w-100">Enviar</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
