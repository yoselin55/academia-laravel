@extends('layouts.academia')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/galeria.css') }}">
@endpush

@section('content')

    <main class="mt-5 pt-5 mb-5">
        <h2 class="text-center mb-4">NUESTRA GALERÍA</h2>
        <section>
            <img src="{{ asset('images/galeria/img00.jpg') }}" alt="" class="img-galeria">
            <img src="{{ asset('images/galeria/img01.jpg') }}" alt="" class="img-galeria">
            <img src="{{ asset('images/galeria/img02.jpg') }}" alt="" class="img-galeria">
            <img src="{{ asset('images/galeria/img03.jpg') }}" alt="" class="img-galeria">
            <img src="{{ asset('images/galeria/img04.jpg') }}" alt="" class="img-galeria">
            <img src="{{ asset('images/galeria/img05.jpg') }}" alt="" class="img-galeria">
            <img src="{{ asset('images/galeria/img06.jpg') }}" alt="" class="img-galeria">
            <img src="{{ asset('images/galeria/img07.jpg') }}" alt="" class="img-galeria">
        </section>
    </main>

@endsection

@push('scripts')
<script>
    $(".img-galeria").click(function(a) {
        let img = a.target.src;
        let modelo = '<div class="modelo"><img src="' + img + '" alt="" class="img-modelo"><div class="cerrar">x</div></div>';
        $("body, html").append(modelo);
        $(".cerrar").click(function() { $(".modelo").remove(); });
        $("body, html").keyup(function(e) { if (e.which == 27) { $(".modelo").remove(); } });
    });
</script>
@endpush
