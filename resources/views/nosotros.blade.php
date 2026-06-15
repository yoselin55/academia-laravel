@extends('layouts.academia')

@section('content')

    <div id="carouselNosotros" class="carousel slide mt-5" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselNosotros" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carouselNosotros" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carouselNosotros" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('images/img/banner4.png') }}" class="d-block w-100" alt="Banner">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/img/banner3.png') }}" class="d-block w-100" alt="Banner">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/img/banner2.png') }}" class="d-block w-100" alt="Banner">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselNosotros" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselNosotros" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <header class="my-5">
        <div class="container">
            <h2>NOSOTROS</h2>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptas, voluptate.</p>
            <img src="{{ asset('images/img/img01.png') }}" alt="" width="450px" class="d-block mx-auto img-fluid">
        </div>
    </header>

    <main class="container mb-5">
        <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-danger text-white" type="button"
                        data-bs-toggle="collapse" data-bs-target="#flush-collapseOne">
                        ¿Dónde obtenemos los materiales para las clases?
                    </button>
                </h2>
                <div id="flush-collapseOne" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        Nuestros materiales son elaborados por nuestros docentes especializados y están disponibles en la plataforma virtual de la academia.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-danger text-white" type="button"
                        data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo">
                        ¿Cuáles son los horarios disponibles?
                    </button>
                </h2>
                <div id="flush-collapseTwo" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        Contamos con horarios de mañana, tarde y noche para adaptarnos a tu disponibilidad.
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection
