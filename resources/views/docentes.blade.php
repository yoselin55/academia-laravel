@extends('layouts.academia')

@push('styles')
<style>
    .page-hero { background: linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%); padding: 120px 0 60px; }
    .page-hero h1 { font-weight: 800; color: #fff; }
    .page-hero p  { color: rgba(255,255,255,0.55); }
    .docente-card { border: none; border-radius: 20px; overflow: hidden; transition: transform .3s, box-shadow .3s; text-align: center; }
    .docente-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
    .docente-foto { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #f59e0b; margin: 24px auto 14px; display: block; }
    .docente-foto-placeholder { width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg,#1e293b,#334155); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: #94a3b8; margin: 24px auto 14px; border: 4px solid #f59e0b; }
    .docente-card h5 { font-weight: 700; color: #0f172a; margin-bottom: 4px; }
    .docente-especialidad { color: #f59e0b; font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
    .docente-card p { font-size: .84rem; color: #64748b; padding: 0 16px 16px; }
    .docente-card .social a { color: #94a3b8; margin: 0 5px; font-size: 1rem; transition: color .2s; }
    .docente-card .social a:hover { color: #f59e0b; }
    .stat-box { background: linear-gradient(135deg,#0f172a,#1e3a5f); border-radius: 16px; padding: 32px; color: #fff; text-align: center; }
    .stat-box .num { font-size: 2.5rem; font-weight: 800; color: #f59e0b; }
    .stat-box .lbl { font-size: .85rem; color: rgba(255,255,255,0.5); margin-top: 4px; }
</style>
@endpush

@section('content')

<div class="page-hero text-center">
    <div class="container">
        <span style="background:#f59e0b;color:#0f172a;font-size:.72rem;font-weight:700;padding:4px 14px;border-radius:50px;" class="d-inline-block mb-3">Equipo Docente</span>
        <h1 class="display-5 mt-2">Nuestros Docentes</h1>
        <p class="lead">Profesionales comprometidos con tu aprendizaje</p>
    </div>
</div>

{{-- Estadísticas --}}
<section class="py-5" style="background:#f8fafc">
    <div class="container">
        <div class="row g-3 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="num">15+</div>
                    <div class="lbl">Docentes Titulados</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="num">10+</div>
                    <div class="lbl">Años de Experiencia</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="num">500+</div>
                    <div class="lbl">Alumnos Formados</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="num">98%</div>
                    <div class="lbl">Satisfacción</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Docentes --}}
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-2" style="color:#0f172a">Conoce al Equipo</h2>
        <p class="text-center text-muted mb-5">Cada docente es un experto apasionado por enseñar</p>

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <div class="card docente-card shadow-sm h-100">
                    <img src="{{ asset('images/docentes/docente1.jpg') }}" class="docente-foto" alt="Docente 1"
                         onerror="this.outerHTML='<div class=\'docente-foto-placeholder\'><i class=\'bi bi-person-fill\'></i></div>'">
                    <h5>Prof. Carlos Mendoza</h5>
                    <div class="docente-especialidad">Matemática · Física</div>
                    <p>Licenciado en Ciencias con maestría en Educación. 12 años formando estudiantes de alto rendimiento.</p>
                    <div class="social pb-3">
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                        <a href="#"><i class="bi bi-envelope"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card docente-card shadow-sm h-100">
                    <img src="{{ asset('images/docentes/docente2.jpg') }}" class="docente-foto" alt="Docente 2"
                         onerror="this.outerHTML='<div class=\'docente-foto-placeholder\'><i class=\'bi bi-person-fill\'></i></div>'">
                    <h5>Prof. María Quispe</h5>
                    <div class="docente-especialidad">Comunicación · Literatura</div>
                    <p>Magíster en Lingüística Aplicada. Especialista en comprensión lectora y argumentación académica.</p>
                    <div class="social pb-3">
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                        <a href="#"><i class="bi bi-envelope"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card docente-card shadow-sm h-100">
                    <img src="{{ asset('images/docentes/docente3.jpg') }}" class="docente-foto" alt="Docente 3"
                         onerror="this.outerHTML='<div class=\'docente-foto-placeholder\'><i class=\'bi bi-person-fill\'></i></div>'">
                    <h5>Prof. Luis Torres</h5>
                    <div class="docente-especialidad">Inglés · Francés</div>
                    <p>Certificado Cambridge CELTA con 8 años de experiencia en enseñanza de idiomas para adultos y jóvenes.</p>
                    <div class="social pb-3">
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                        <a href="#"><i class="bi bi-envelope"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card docente-card shadow-sm h-100">
                    <img src="{{ asset('images/docentes/docente4.jpg') }}" class="docente-foto" alt="Docente 4"
                         onerror="this.outerHTML='<div class=\'docente-foto-placeholder\'><i class=\'bi bi-person-fill\'></i></div>'">
                    <h5>Prof. Ana Flores</h5>
                    <div class="docente-especialidad">Química · Biología</div>
                    <p>Bioquímica con doctorado en Ciencias Naturales. Metodología experimental e innovadora en cada clase.</p>
                    <div class="social pb-3">
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                        <a href="#"><i class="bi bi-envelope"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card docente-card shadow-sm h-100">
                    <img src="{{ asset('images/docentes/docente5.jpg') }}" class="docente-foto" alt="Docente 5"
                         onerror="this.outerHTML='<div class=\'docente-foto-placeholder\'><i class=\'bi bi-person-fill\'></i></div>'">
                    <h5>Prof. Roberto Silva</h5>
                    <div class="docente-especialidad">Historia · Geografía</div>
                    <p>Historiador con experiencia en investigación y docencia universitaria. Clases dinámicas y participativas.</p>
                    <div class="social pb-3">
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                        <a href="#"><i class="bi bi-envelope"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card docente-card shadow-sm h-100">
                    <img src="{{ asset('images/docentes/docente6.jpg') }}" class="docente-foto" alt="Docente 6"
                         onerror="this.outerHTML='<div class=\'docente-foto-placeholder\'><i class=\'bi bi-person-fill\'></i></div>'">
                    <h5>Prof. Sandra Vega</h5>
                    <div class="docente-especialidad">Computación · Tecnología</div>
                    <p>Ingeniera de Sistemas con certificaciones en programación y herramientas digitales para educación.</p>
                    <div class="social pb-3">
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                        <a href="#"><i class="bi bi-envelope"></i></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
