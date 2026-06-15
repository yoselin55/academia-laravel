@extends('layouts.academia')

@section('content')

    {{-- Carousel --}}
    <div id="carouselExampleCaptions" class="carousel slide mt-5" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('images/img/banner1.png') }}" class="d-block w-100" alt="Banner 1">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Bienvenidos a Triunfadores</h5>
                    <p>Tu éxito académico comienza con nosotros.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/img/banner2.png') }}" class="d-block w-100" alt="Banner 2">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Plana Docente Calificada</h5>
                    <p>Aprende de los mejores profesionales.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/img/banner3.png') }}" class="d-block w-100" alt="Banner 3">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Metodología Innovadora</h5>
                    <p>Herramientas modernas para tu aprendizaje.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    {{-- Nuestra Empresa --}}
    <header class="my-5">
        <div class="container">
            <h2 class="text-center">NUESTRA EMPRESA</h2>
            <p class="text-center">Líderes en formación educativa con años de experiencia.</p>
            <img src="{{ asset('images/img/img00.png') }}" alt="" width="450px" class="d-block mx-auto img-fluid">
        </div>
    </header>

    {{-- Sección Aprende --}}
    <section class="container mb-5">
        <div class="row">
            <div class="col-lg-6 align-self-center">
                <h2>Aprende con nosotros</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptas, voluptate.</p>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('images/img/img01.png') }}" alt="" class="w-100">
            </div>
        </div>
    </section>

@endsection

