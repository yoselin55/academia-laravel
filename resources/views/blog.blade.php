@extends('layouts.academia')

@section('content')

    <section class="mt-5 pt-4 pb-5" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 80vh;">
        <div class="container h-100">
            <div class="row align-items-center pt-4">

                <div class="col-lg-6 text-center text-lg-start">
                    <h2 class="text-white fw-bold display-5 mb-0">AHORA TAMBIÉN...</h2>
                    <h2 class="text-white fw-bold display-6 mb-4">COMUNICADOS POR</h2>

                    <div class="d-inline-flex align-items-center bg-danger rounded-pill p-1 pe-4 shadow">
                        <div class="bg-white rounded-pill px-4 py-2 me-3">
                            <h3 class="text-danger fw-bold mb-0">955 148 975</h3>
                        </div>
                        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" width="50">
                    </div>
                </div>

                <div class="col-lg-6 text-center mt-4 mt-lg-0">
                    <img src="{{ asset('images/galeria/img06.jpg') }}" alt="Estudiantes" class="img-fluid rounded shadow" style="max-height:350px; object-fit:cover;">
                </div>

            </div>

            <div class="text-center mt-5">
                <h5 class="text-secondary fw-light">Bienvenidos a <span class="text-white fw-bold">Triunfadores</span></h5>
                <p class="text-muted">Tu éxito académico comienza con nosotros.</p>
            </div>
        </div>
    </section>

@endsection
