@extends('layouts.academia')

@push('styles')
<style>
    .page-hero { background: linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%); padding: 120px 0 60px; }
    .page-hero h1 { font-weight: 800; color: #fff; }
    .page-hero p  { color: rgba(255,255,255,0.55); }
    .search-box { background: rgba(255,255,255,0.1); border: 1.5px solid rgba(255,255,255,0.2); border-radius: 50px; padding: 10px 20px; display: flex; align-items: center; gap: 10px; max-width: 500px; margin: 24px auto 0; }
    .search-box input { background: transparent; border: none; outline: none; color: #fff; flex: 1; font-size: .9rem; }
    .search-box input::placeholder { color: rgba(255,255,255,0.4); }
    .search-box i { color: rgba(255,255,255,0.5); }
    .libro-card { border: none; border-radius: 16px; overflow: hidden; transition: transform .3s, box-shadow .3s; }
    .libro-card:hover { transform: translateY(-5px); box-shadow: 0 16px 40px rgba(0,0,0,0.14); }
    .libro-cover { height: 220px; object-fit: cover; width: 100%; }
    .libro-cover-placeholder { height: 220px; display: flex; align-items: center; justify-content: center; font-size: 4rem; }
    .libro-card .card-body { padding: 16px; }
    .libro-card h6 { font-weight: 700; font-size: .88rem; color: #0f172a; margin-bottom: 3px; }
    .libro-autor { font-size: .78rem; color: #94a3b8; margin-bottom: 8px; }
    .libro-cat { font-size: .7rem; font-weight: 700; padding: 3px 10px; border-radius: 50px; }
    .cat-ciencias { background: #dbeafe; color: #1d4ed8; }
    .cat-humanidades { background: #fef3c7; color: #92400e; }
    .cat-tecnologia { background: #d1fae5; color: #065f46; }
    .cat-idiomas { background: #ede9fe; color: #5b21b6; }
    .cat-arte { background: #fce7f3; color: #9d174d; }
    .btn-descargar { font-size: .78rem; font-weight: 600; color: #0f172a; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 50px; border: 1.5px solid #e5e7eb; transition: all .2s; }
    .btn-descargar:hover { background: #f59e0b; border-color: #f59e0b; color: #0f172a; }
    .stats-strip { background: #f59e0b; padding: 20px 0; }
    .stats-strip .item { text-align: center; }
    .stats-strip .num { font-size: 1.8rem; font-weight: 800; color: #0f172a; }
    .stats-strip .lbl { font-size: .78rem; color: rgba(0,0,0,.55); font-weight: 500; }
</style>
@endpush

@section('content')

<div class="page-hero text-center">
    <div class="container">
        <span style="background:#f59e0b;color:#0f172a;font-size:.72rem;font-weight:700;padding:4px 14px;border-radius:50px;" class="d-inline-block mb-3">Recursos Educativos</span>
        <h1 class="display-5 mt-2">Biblioteca Digital</h1>
        <p class="lead">Accede a libros, guías y materiales de estudio</p>
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Buscar libros, autores, materias...">
        </div>
    </div>
</div>

{{-- Stats strip --}}
<div class="stats-strip">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-md-3 item">
                <div class="num">120+</div>
                <div class="lbl">Libros disponibles</div>
            </div>
            <div class="col-6 col-md-3 item">
                <div class="num">8</div>
                <div class="lbl">Categorías</div>
            </div>
            <div class="col-6 col-md-3 item">
                <div class="num">Libre</div>
                <div class="lbl">Acceso para alumnos</div>
            </div>
            <div class="col-6 col-md-3 item">
                <div class="num">24/7</div>
                <div class="lbl">Disponible siempre</div>
            </div>
        </div>
    </div>
</div>

<section class="py-5" style="background:#f8fafc">
    <div class="container">

        {{-- Categorías --}}
        <div class="d-flex flex-wrap gap-2 mb-5 justify-content-center">
            <span class="libro-cat cat-ciencias px-3 py-2" style="cursor:pointer">Ciencias</span>
            <span class="libro-cat cat-humanidades px-3 py-2" style="cursor:pointer">Humanidades</span>
            <span class="libro-cat cat-tecnologia px-3 py-2" style="cursor:pointer">Tecnología</span>
            <span class="libro-cat cat-idiomas px-3 py-2" style="cursor:pointer">Idiomas</span>
            <span class="libro-cat cat-arte px-3 py-2" style="cursor:pointer">Arte</span>
        </div>

        <div class="row g-4">

            <div class="col-6 col-md-4 col-lg-3">
                <div class="card libro-card shadow-sm h-100">
                    <img src="{{ asset('images/libros/libro1.jpg') }}" class="libro-cover" alt="Libro 1"
                         onerror="this.outerHTML='<div class=\'libro-cover-placeholder\' style=\'background:linear-gradient(135deg,#dbeafe,#bfdbfe)\'><span>📐</span></div>'">
                    <div class="card-body">
                        <span class="libro-cat cat-ciencias">Ciencias</span>
                        <h6 class="mt-2">Álgebra Superior</h6>
                        <p class="libro-autor"><i class="bi bi-person me-1"></i>García, M.</p>
                        <a href="https://openstax.org/books/college-algebra-2e/pages/1-introduction-to-prerequisites" target="_blank" rel="noopener" class="btn-descargar"><i class="bi bi-box-arrow-up-right"></i>Ver libro</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <div class="card libro-card shadow-sm h-100">
                    <img src="{{ asset('images/libros/libro2.jpg') }}" class="libro-cover" alt="Libro 2"
                         onerror="this.outerHTML='<div class=\'libro-cover-placeholder\' style=\'background:linear-gradient(135deg,#fef3c7,#fde68a)\'><span>📖</span></div>'">
                    <div class="card-body">
                        <span class="libro-cat cat-humanidades">Humanidades</span>
                        <h6 class="mt-2">Comprensión Lectora</h6>
                        <p class="libro-autor"><i class="bi bi-person me-1"></i>Quispe, A.</p>
                        <a href="https://www.scielo.org.pe/scielo.php?pid=S2307-79992020000100009&script=sci_arttext" target="_blank" rel="noopener" class="btn-descargar"><i class="bi bi-box-arrow-up-right"></i>Ver libro</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <div class="card libro-card shadow-sm h-100">
                    <img src="{{ asset('images/libros/libro3.jpg') }}" class="libro-cover" alt="Libro 3"
                         onerror="this.outerHTML='<div class=\'libro-cover-placeholder\' style=\'background:linear-gradient(135deg,#d1fae5,#a7f3d0)\'><span>💻</span></div>'">
                    <div class="card-body">
                        <span class="libro-cat cat-tecnologia">Tecnología</span>
                        <h6 class="mt-2">Introducción a la Programación</h6>
                        <p class="libro-autor"><i class="bi bi-person me-1"></i>Torres, R.</p>
                        <a href="https://openstax.org/books/introduction-python-programming/pages/preface" target="_blank" rel="noopener" class="btn-descargar"><i class="bi bi-box-arrow-up-right"></i>Ver libro</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <div class="card libro-card shadow-sm h-100">
                    <img src="{{ asset('images/libros/libro4.jpg') }}" class="libro-cover" alt="Libro 4"
                         onerror="this.outerHTML='<div class=\'libro-cover-placeholder\' style=\'background:linear-gradient(135deg,#ede9fe,#ddd6fe)\'><span>🌍</span></div>'">
                    <div class="card-body">
                        <span class="libro-cat cat-idiomas">Idiomas</span>
                        <h6 class="mt-2">English Grammar in Use</h6>
                        <p class="libro-autor"><i class="bi bi-person me-1"></i>Murphy, R.</p>
                        <a href="https://archive.org/search?query=english+grammar+in+use+murphy" target="_blank" rel="noopener" class="btn-descargar"><i class="bi bi-box-arrow-up-right"></i>Ver libro</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <div class="card libro-card shadow-sm h-100">
                    <img src="{{ asset('images/libros/libro5.jpg') }}" class="libro-cover" alt="Libro 5"
                         onerror="this.outerHTML='<div class=\'libro-cover-placeholder\' style=\'background:linear-gradient(135deg,#dbeafe,#bfdbfe)\'><span>🔬</span></div>'">
                    <div class="card-body">
                        <span class="libro-cat cat-ciencias">Ciencias</span>
                        <h6 class="mt-2">Física Universitaria</h6>
                        <p class="libro-autor"><i class="bi bi-person me-1"></i>Sears & Zemansky</p>
                        <a href="https://openstax.org/books/university-physics-volume-1/pages/preface" target="_blank" rel="noopener" class="btn-descargar"><i class="bi bi-box-arrow-up-right"></i>Ver libro</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <div class="card libro-card shadow-sm h-100">
                    <img src="{{ asset('images/libros/libro6.jpg') }}" class="libro-cover" alt="Libro 6"
                         onerror="this.outerHTML='<div class=\'libro-cover-placeholder\' style=\'background:linear-gradient(135deg,#fce7f3,#fbcfe8)\'><span>🎨</span></div>'">
                    <div class="card-body">
                        <span class="libro-cat cat-arte">Arte</span>
                        <h6 class="mt-2">Historia del Arte</h6>
                        <p class="libro-autor"><i class="bi bi-person me-1"></i>Gombrich, E.</p>
                        <a href="https://archive.org/search?query=gombrich+story+of+art" target="_blank" rel="noopener" class="btn-descargar"><i class="bi bi-box-arrow-up-right"></i>Ver libro</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <div class="card libro-card shadow-sm h-100">
                    <img src="{{ asset('images/libros/libro7.jpg') }}" class="libro-cover" alt="Libro 7"
                         onerror="this.outerHTML='<div class=\'libro-cover-placeholder\' style=\'background:linear-gradient(135deg,#fef3c7,#fde68a)\'><span>📜</span></div>'">
                    <div class="card-body">
                        <span class="libro-cat cat-humanidades">Humanidades</span>
                        <h6 class="mt-2">Historia del Perú</h6>
                        <p class="libro-autor"><i class="bi bi-person me-1"></i>Basadre, J.</p>
                        <a href="https://archive.org/search?query=basadre+historia+del+peru" target="_blank" rel="noopener" class="btn-descargar"><i class="bi bi-box-arrow-up-right"></i>Ver libro</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <div class="card libro-card shadow-sm h-100">
                    <img src="{{ asset('images/libros/libro8.jpg') }}" class="libro-cover" alt="Libro 8"
                         onerror="this.outerHTML='<div class=\'libro-cover-placeholder\' style=\'background:linear-gradient(135deg,#d1fae5,#a7f3d0)\'><span>🖥️</span></div>'">
                    <div class="card-body">
                        <span class="libro-cat cat-tecnologia">Tecnología</span>
                        <h6 class="mt-2">Office 365 Completo</h6>
                        <p class="libro-autor"><i class="bi bi-person me-1"></i>Vega, S.</p>
                        <a href="https://support.microsoft.com/es-es/training" target="_blank" rel="noopener" class="btn-descargar"><i class="bi bi-box-arrow-up-right"></i>Ver libro</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
