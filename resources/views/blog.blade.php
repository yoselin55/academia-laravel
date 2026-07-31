@extends('layouts.academia')

@push('styles')
<style>
/* ── General ── */
.section-label { font-size:.68rem; font-weight:800; letter-spacing:2px; text-transform:uppercase; }
.divider-gold  { width:40px; height:3px; background:#f59e0b; border-radius:2px; margin:10px 0 0; }

/* ── HERO ── */
.blog-masthead { background:#0f172a; padding:90px 0 0; }
.blog-masthead .intro-label { color:#f59e0b; font-size:.72rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; }
.blog-masthead h1 { font-size:clamp(2.2rem,5vw,3.4rem); font-weight:900; color:#fff; line-height:1.1; }
.blog-masthead .lead { color:rgba(255,255,255,.45); font-size:.95rem; }

/* ── WELCOME STRIP ── */
.welcome-strip { background: linear-gradient(100deg,#f59e0b 0%,#d97706 100%); }
.welcome-strip .stat-num  { font-size:2.4rem; font-weight:900; color:#0f172a; line-height:1; }
.welcome-strip .stat-lbl  { font-size:.68rem; font-weight:700; color:rgba(0,0,0,.5); text-transform:uppercase; letter-spacing:1px; }

/* ── TESTIMONIOS — estilo revista ── */
.testi-section { background:#0f172a; }
.testi-marquee { display:flex; gap:0; }
.testi-item { padding:48px 40px; border-right:1px solid rgba(255,255,255,.06); flex:1; min-width:0; }
.testi-item:last-child { border-right:none; }
.testi-stars { color:#f59e0b; font-size:.9rem; letter-spacing:2px; }
.testi-quote { font-size:.95rem; color:rgba(255,255,255,.65); line-height:1.75; font-style:italic; margin:14px 0 20px; }
.testi-badge-sm { background:#f59e0b; color:#0f172a; font-size:.62rem; font-weight:800; padding:2px 10px; border-radius:50px; text-transform:uppercase; letter-spacing:.5px; }
.testi-avatar { width:44px; height:44px; border-radius:50%; object-fit:cover; border:2px solid rgba(245,158,11,.4); }
.testi-name { font-weight:700; font-size:.82rem; color:#fff; }
.testi-role { font-size:.72rem; color:rgba(255,255,255,.35); }

/* ── ARTÍCULOS — layout editorial ── */
.featured-art { position:relative; border-radius:20px; overflow:hidden; display:block; text-decoration:none; }
.featured-art img { width:100%; height:460px; object-fit:cover; transition:transform .5s; }
.featured-art:hover img { transform:scale(1.03); }
.featured-art-overlay { position:absolute; inset:0; background:linear-gradient(to top,rgba(10,15,30,.95) 45%,rgba(10,15,30,.15) 100%); }
.featured-art-content { position:absolute; bottom:0; left:0; right:0; padding:36px; }
.featured-art-content .cat-tag { font-size:.65rem; font-weight:800; padding:3px 12px; border-radius:50px; display:inline-block; margin-bottom:12px; }
.featured-art-content h2 { font-size:1.55rem; font-weight:800; color:#fff; line-height:1.3; margin-bottom:10px; }
.featured-art-content .meta { font-size:.72rem; color:rgba(255,255,255,.4); }
.featured-art-content .read-link { color:#f59e0b; font-size:.78rem; font-weight:700; display:inline-flex; align-items:center; gap:5px; margin-top:14px; }

.side-art { display:flex; gap:16px; align-items:flex-start; padding:20px 0; border-bottom:1px solid #f1f5f9; text-decoration:none; }
.side-art:last-child { border-bottom:none; padding-bottom:0; }
.side-art img { width:90px; height:72px; border-radius:10px; object-fit:cover; flex-shrink:0; }
.side-art .cat-tag-sm { font-size:.6rem; font-weight:800; padding:2px 8px; border-radius:50px; display:inline-block; margin-bottom:5px; }
.side-art h6 { font-size:.85rem; font-weight:700; color:#0f172a; line-height:1.35; margin:0 0 5px; }
.side-art .meta-sm { font-size:.7rem; color:#94a3b8; }

.list-art { display:flex; gap:24px; align-items:center; padding:24px 0; border-bottom:1px solid #f1f5f9; text-decoration:none; }
.list-art:last-child { border-bottom:none; }
.list-art img { width:130px; height:100px; border-radius:12px; object-fit:cover; flex-shrink:0; transition:transform .3s; }
.list-art:hover img { transform:scale(1.04); }
.list-art .cat-tag { font-size:.63rem; font-weight:800; padding:2px 10px; border-radius:50px; display:inline-block; margin-bottom:7px; }
.list-art h5 { font-size:.97rem; font-weight:800; color:#0f172a; line-height:1.4; margin:0 0 6px; }
.list-art p { font-size:.82rem; color:#64748b; margin:0 0 6px; }
.list-art .meta-sm { font-size:.71rem; color:#94a3b8; }
.list-art:hover h5 { color:#f59e0b; }

/* ── GUÍAS — layout chapters ── */
.guide-row { display:flex; gap:0; background:#fff; border-radius:18px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,.07); margin-bottom:20px; }
.guide-row:hover { box-shadow:0 8px 36px rgba(0,0,0,.12); }
.guide-accent { width:6px; flex-shrink:0; }
.guide-content { flex:1; padding:28px 28px 24px; }
.guide-content .gcat  { font-size:.65rem; font-weight:800; letter-spacing:1px; text-transform:uppercase; }
.guide-content h5  { font-size:1.05rem; font-weight:800; color:#0f172a; margin:6px 0 8px; }
.guide-content p   { font-size:.83rem; color:#64748b; margin-bottom:14px; }
.guide-steps-inline { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:16px; }
.guide-step-chip { font-size:.68rem; font-weight:600; color:#475569; background:#f1f5f9; border-radius:50px; padding:4px 12px; display:inline-flex; align-items:center; gap:4px; }
.guide-step-chip span { color:#f59e0b; font-weight:800; }
.guide-footer { display:flex; align-items:center; justify-content:space-between; }
.guide-meta-sm { font-size:.7rem; color:#94a3b8; }
.btn-guia { background:#0f172a; color:#fff; border-radius:50px; font-size:.75rem; font-weight:700; padding:7px 20px; text-decoration:none; transition:background .2s; display:inline-flex; align-items:center; gap:5px; }
.btn-guia:hover { background:#f59e0b; color:#0f172a; }
.guide-img { width:160px; flex-shrink:0; object-fit:cover; }

/* ── TIPS ── */
.tip-strip { display:grid; grid-template-columns:repeat(4,1fr); gap:1px; background:#e5e7eb; border-radius:16px; overflow:hidden; }
.tip-item { background:#fff; padding:28px 24px; }
.tip-icon { font-size:1.6rem; margin-bottom:12px; }
.tip-item h6 { font-weight:800; font-size:.88rem; color:#0f172a; margin-bottom:6px; }
.tip-item p  { font-size:.8rem; color:#64748b; margin:0; line-height:1.65; }

/* ── BANNER ── */
.wa-banner { background:linear-gradient(135deg,#0f172a,#1e3a5f); border-radius:20px; }

@media(max-width:767px){
    .tip-strip { grid-template-columns:repeat(2,1fr); }
    .featured-art img { height:280px; }
    .guide-img { display:none; }
    .guide-row { flex-direction:column; }
    .guide-accent { width:100%; height:6px; }
}
</style>
@endpush

@section('content')

{{-- ══════════ MASTHEAD ══════════ --}}
<div class="blog-masthead">
    <div class="container pb-5">
        <div class="row align-items-end">
            <div class="col-lg-7 pb-4">
                <span class="intro-label d-block mb-3">Blog Académico · Academia Triunfadores</span>
                <h1>Aprende.<br>Crece.<br><span style="color:#f59e0b">Triunfa.</span></h1>
                <p class="lead mt-3">Artículos educativos, guías paso a paso y las historias reales de los alumnos que ya cambiaron su futuro.</p>
            </div>
            <div class="col-lg-5 pb-4">
                <div class="row g-3">
                    <div class="col-6" style="border-right:1px solid rgba(255,255,255,.08);padding-right:24px">
                        <div style="font-size:2.8rem;font-weight:900;color:#f59e0b;line-height:1">500+</div>
                        <div style="font-size:.72rem;color:rgba(255,255,255,.35);letter-spacing:1px;text-transform:uppercase;margin-top:4px">Alumnos formados</div>
                    </div>
                    <div class="col-6 ps-4">
                        <div style="font-size:2.8rem;font-weight:900;color:#fff;line-height:1">98%</div>
                        <div style="font-size:.72rem;color:rgba(255,255,255,.35);letter-spacing:1px;text-transform:uppercase;margin-top:4px">Tasa de satisfacción</div>
                    </div>
                    <div class="col-6" style="border-right:1px solid rgba(255,255,255,.08);border-top:1px solid rgba(255,255,255,.08);padding:20px 24px 0 0">
                        <div style="font-size:2.8rem;font-weight:900;color:#fff;line-height:1">40+</div>
                        <div style="font-size:.72rem;color:rgba(255,255,255,.35);letter-spacing:1px;text-transform:uppercase;margin-top:4px">Artículos publicados</div>
                    </div>
                    <div class="col-6" style="border-top:1px solid rgba(255,255,255,.08);padding:20px 0 0 16px">
                        <div style="font-size:2.8rem;font-weight:900;color:#f59e0b;line-height:1">6</div>
                        <div style="font-size:.72rem;color:rgba(255,255,255,.35);letter-spacing:1px;text-transform:uppercase;margin-top:4px">Cursos disponibles</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Línea de corte ──────────────────────── --}}
    <div style="height:6px;background:linear-gradient(90deg,#f59e0b,#d97706 40%,#0f172a 40%)"></div>
</div>

{{-- ══════════ TESTIMONIOS ══════════ --}}
<div class="testi-section py-5">
    <div class="container">
        <div class="d-flex align-items-center gap-4 mb-4">
            <div>
                <div class="section-label" style="color:#f59e0b">Lo que dicen nuestros alumnos</div>
                <div class="divider-gold mt-2"></div>
            </div>
            <div style="flex:1;height:1px;background:rgba(255,255,255,.07)"></div>
        </div>

        <div class="testi-marquee">
            <div class="testi-item">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-quote">"Llegué con miedo a las matemáticas y salí amándolas. Gracias a ellos logré ingresar a la UNI en mi segundo intento."</p>
                <div class="d-flex align-items-center gap-3">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" class="testi-avatar" alt="Valentina">
                    <div>
                        <div class="testi-name">Valentina Quispe</div>
                        <div class="testi-role">Ing. de Sistemas · UNI</div>
                    </div>
                    <span class="testi-badge-sm ms-auto">Ingresó UNI</span>
                </div>
            </div>
            <div class="testi-item">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-quote">"En 8 meses pasé de reprobar a ingresar a San Marcos. No solo te enseñan el contenido, sino cómo estudiar."</p>
                <div class="d-flex align-items-center gap-3">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" class="testi-avatar" alt="Diego">
                    <div>
                        <div class="testi-name">Diego Ramos</div>
                        <div class="testi-role">Medicina · UNMSM</div>
                    </div>
                    <span class="testi-badge-sm ms-auto">Ingresó UNMSM</span>
                </div>
            </div>
            <div class="testi-item">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-quote">"Pasé de básico a avanzado en inglés y conseguí una beca completa para estudiar en el extranjero."</p>
                <div class="d-flex align-items-center gap-3">
                    <img src="https://randomuser.me/api/portraits/women/68.jpg" class="testi-avatar" alt="Lucía">
                    <div>
                        <div class="testi-name">Lucía Torres</div>
                        <div class="testi-role">Idiomas · Beca Internacional</div>
                    </div>
                    <span class="testi-badge-sm ms-auto">Beca completa</span>
                </div>
            </div>
        </div>

        <div class="testi-marquee mt-1">
            <div class="testi-item">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-quote">"Aprendí computación desde cero y hoy trabajo como freelancer mientras estudio en la PUCP."</p>
                <div class="d-flex align-items-center gap-3">
                    <img src="https://randomuser.me/api/portraits/men/54.jpg" class="testi-avatar" alt="Sebastián">
                    <div>
                        <div class="testi-name">Sebastián Condori</div>
                        <div class="testi-role">Computación · PUCP</div>
                    </div>
                    <span class="testi-badge-sm ms-auto">Ingresó PUCP</span>
                </div>
            </div>
            <div class="testi-item">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-quote">"Vine de una ciudad pequeña sin mucha base. Adaptaron las clases a mi ritmo. Hoy estoy en el top 10 de mi carrera."</p>
                <div class="d-flex align-items-center gap-3">
                    <img src="https://randomuser.me/api/portraits/women/29.jpg" class="testi-avatar" alt="Camila">
                    <div>
                        <div class="testi-name">Camila Vargas</div>
                        <div class="testi-role">Ciencias · 2024</div>
                    </div>
                    <span class="testi-badge-sm ms-auto">Top 10</span>
                </div>
            </div>
            <div class="testi-item">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-quote">"El profesor de matemáticas se quedaba después de clases para ayudarme. Ese nivel de compromiso no se ve en todos lados."</p>
                <div class="d-flex align-items-center gap-3">
                    <img src="https://randomuser.me/api/portraits/men/76.jpg" class="testi-avatar" alt="Andrés">
                    <div>
                        <div class="testi-name">Andrés Chipana</div>
                        <div class="testi-role">Matemáticas · 2025</div>
                    </div>
                    <span class="testi-badge-sm ms-auto">Premio al mérito</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ══════════ ARTÍCULOS — EDITORIAL ══════════ --}}
<section style="background:#f8fafc;padding:70px 0">
<div class="container">

    <div class="d-flex align-items-center gap-4 mb-5">
        <div>
            <div class="section-label" style="color:#0f172a">Artículos Educativos</div>
            <div class="divider-gold"></div>
        </div>
        <div style="flex:1;height:1px;background:#e5e7eb"></div>
        <span style="font-size:.78rem;color:#94a3b8">Por nuestros docentes</span>
    </div>

    {{-- Fila 1: Featured grande + 2 small ── --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <a href="{{ route('blog.show','algebra-rapido') }}" class="featured-art">
                <img src="https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=800&h=480&fit=crop" alt="Álgebra">
                <div class="featured-art-overlay"></div>
                <div class="featured-art-content">
                    <span class="cat-tag" style="background:#dbeafe;color:#1d4ed8">Matemática</span>
                    <h2>5 técnicas para resolver problemas de álgebra más rápido</h2>
                    <div class="meta"><i class="bi bi-calendar3 me-1"></i>10 Jun 2026 &nbsp;·&nbsp; <i class="bi bi-clock me-1"></i>5 min lectura · Prof. Carlos Mendoza</div>
                    <div class="read-link">Leer artículo <i class="bi bi-arrow-right"></i></div>
                </div>
            </a>
        </div>
        <div class="col-lg-5 d-flex flex-column justify-content-between">
            <a href="{{ route('blog.show','vocabulario-ingles') }}" class="side-art" style="text-decoration:none">
                <img src="https://images.unsplash.com/photo-1457369804613-52c61a468e7d?w=200&h=150&fit=crop" alt="Inglés">
                <div>
                    <span class="side-art cat-tag-sm" style="background:#dcfce7;color:#166534">Idiomas</span>
                    <h6>Cómo aprender vocabulario en inglés sin olvidarlo al día siguiente</h6>
                    <div class="side-art meta-sm"><i class="bi bi-clock me-1"></i>4 min · Prof. Ana Castillo</div>
                </div>
            </a>
            <a href="{{ route('blog.show','herramientas-digitales') }}" class="side-art" style="text-decoration:none">
                <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=200&h=150&fit=crop" alt="Tecnología">
                <div>
                    <span class="side-art cat-tag-sm" style="background:#fef3c7;color:#92400e">Tecnología</span>
                    <h6>Las herramientas digitales que todo estudiante debe conocer en 2026</h6>
                    <div class="side-art meta-sm"><i class="bi bi-clock me-1"></i>6 min · Prof. Roberto Torres</div>
                </div>
            </a>
            <a href="{{ route('blog.show','fisica-newton') }}" class="side-art" style="text-decoration:none">
                <img src="https://images.unsplash.com/photo-1509228468518-180dd4864904?w=200&h=150&fit=crop" alt="Física">
                <div>
                    <span class="side-art cat-tag-sm" style="background:#fee2e2;color:#991b1b">Ciencias</span>
                    <h6>Física sin miedo: las leyes de Newton con ejemplos reales</h6>
                    <div class="side-art meta-sm"><i class="bi bi-clock me-1"></i>5 min · Prof. Luis Paredes</div>
                </div>
            </a>
        </div>
    </div>

    {{-- Fila 2: lista horizontal ── --}}
    <div class="row g-0">
        <div class="col-12">
            <a href="{{ route('blog.show','ensayo-academico') }}" class="list-art" style="text-decoration:none">
                <img src="https://images.unsplash.com/photo-1455390582262-044cdead277a?w=260&h=200&fit=crop" alt="Ensayo">
                <div>
                    <span class="cat-tag" style="background:#ede9fe;color:#6d28d9">Comunicación</span>
                    <h5>Cómo redactar un ensayo académico paso a paso</h5>
                    <p>Estructura, argumentación y estilo: todo lo que necesitas para escribir un ensayo que impresione a tus profesores y sea académicamente sólido.</p>
                    <div class="meta-sm"><i class="bi bi-calendar3 me-1"></i>28 May 2026 &nbsp;·&nbsp; <i class="bi bi-clock me-1"></i>7 min · Prof. María Gutiérrez</div>
                </div>
            </a>
            <a href="{{ route('blog.show','fechas-historicas') }}" class="list-art" style="text-decoration:none">
                <img src="https://images.unsplash.com/photo-1461360370896-922624d12aa1?w=260&h=200&fit=crop" alt="Historia">
                <div>
                    <span class="cat-tag" style="background:#d1fae5;color:#065f46">Historia</span>
                    <h5>Cómo memorizar fechas históricas sin aburrirte en el intento</h5>
                    <p>Mapas mentales, historias conectadas y asociaciones visuales. Los mejores estudiantes de historia no memorizan más — memorizan mejor.</p>
                    <div class="meta-sm"><i class="bi bi-calendar3 me-1"></i>15 May 2026 &nbsp;·&nbsp; <i class="bi bi-clock me-1"></i>4 min · Prof. Patricia Rojas</div>
                </div>
            </a>
        </div>
    </div>

</div>
</section>

{{-- ══════════ GUÍAS ══════════ --}}
<section style="background:#fff;padding:70px 0">
<div class="container">

    <div class="d-flex align-items-center gap-4 mb-5">
        <div>
            <div class="section-label" style="color:#0f172a">Guías Paso a Paso</div>
            <div class="divider-gold"></div>
        </div>
        <div style="flex:1;height:1px;background:#e5e7eb"></div>
        <span style="font-size:.78rem;color:#94a3b8">Tutoriales completos</span>
    </div>

    <a href="{{ route('blog.show','guia-algebra') }}" class="guide-row d-flex" style="text-decoration:none">
        <div class="guide-accent" style="background:linear-gradient(180deg,#3b82f6,#1d4ed8)"></div>
        <div class="guide-content">
            <span class="gcat" style="color:#1d4ed8">📐 Matemática · 30 días</span>
            <h5>Guía para aprender álgebra desde cero en 30 días</h5>
            <p>Plan diario completo: fundamentos, ecuaciones, sistemas y funciones. Con ejercicios resueltos y autoevaluaciones semanales.</p>
            <div class="guide-steps-inline">
                <div class="guide-step-chip"><span>01</span> Fundamentos</div>
                <div class="guide-step-chip"><span>02</span> Ecuaciones</div>
                <div class="guide-step-chip"><span>03</span> Sistemas</div>
                <div class="guide-step-chip"><span>04</span> Funciones</div>
            </div>
            <div class="guide-footer">
                <span class="guide-meta-sm"><i class="bi bi-bar-chart me-1"></i>Básico → Intermedio</span>
                <span class="btn-guia">Ver guía completa <i class="bi bi-arrow-right"></i></span>
            </div>
        </div>
        <img src="https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=320&h=200&fit=crop" class="guide-img" alt="Álgebra">
    </a>

    <a href="{{ route('blog.show','guia-horario') }}" class="guide-row d-flex" style="text-decoration:none">
        <div class="guide-accent" style="background:linear-gradient(180deg,#f59e0b,#d97706)"></div>
        <div class="guide-content">
            <span class="gcat" style="color:#92400e">📅 Productividad · 1 día</span>
            <h5>Guía completa para crear tu horario de estudio semanal</h5>
            <p>Técnicas de gestión del tiempo validadas por expertos en educación y neurociencia. Para todos los niveles y horarios.</p>
            <div class="guide-steps-inline">
                <div class="guide-step-chip"><span>01</span> Audita tu tiempo</div>
                <div class="guide-step-chip"><span>02</span> Identifica horas pico</div>
                <div class="guide-step-chip"><span>03</span> Pomodoro</div>
                <div class="guide-step-chip"><span>04</span> Evalúa cada semana</div>
            </div>
            <div class="guide-footer">
                <span class="guide-meta-sm"><i class="bi bi-bar-chart me-1"></i>Todos los niveles</span>
                <span class="btn-guia">Ver guía completa <i class="bi bi-arrow-right"></i></span>
            </div>
        </div>
        <img src="https://images.unsplash.com/photo-1506784983877-45594efa4cbe?w=320&h=200&fit=crop" class="guide-img" alt="Horario">
    </a>

    <a href="{{ route('blog.show','guia-servidor') }}" class="guide-row d-flex" style="text-decoration:none">
        <div class="guide-accent" style="background:linear-gradient(180deg,#8b5cf6,#6d28d9)"></div>
        <div class="guide-content">
            <span class="gcat" style="color:#6d28d9">💻 Tecnología · 3 horas</span>
            <h5>Guía paso a paso para configurar tu primer servidor web</h5>
            <p>Desde instalar XAMPP hasta publicar tu primer sitio en internet. Sin tecnicismos, con capturas y explicaciones claras para principiantes.</p>
            <div class="guide-steps-inline">
                <div class="guide-step-chip"><span>01</span> Instalar XAMPP</div>
                <div class="guide-step-chip"><span>02</span> Base de datos local</div>
                <div class="guide-step-chip"><span>03</span> Hosting gratuito</div>
                <div class="guide-step-chip"><span>04</span> Dominio propio</div>
            </div>
            <div class="guide-footer">
                <span class="guide-meta-sm"><i class="bi bi-bar-chart me-1"></i>Principiante</span>
                <span class="btn-guia">Ver guía completa <i class="bi bi-arrow-right"></i></span>
            </div>
        </div>
        <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=320&h=200&fit=crop" class="guide-img" alt="Servidor">
    </a>

    <a href="{{ route('blog.show','guia-comprension') }}" class="guide-row d-flex" style="text-decoration:none">
        <div class="guide-accent" style="background:linear-gradient(180deg,#10b981,#065f46)"></div>
        <div class="guide-content">
            <span class="gcat" style="color:#065f46">📖 Comunicación · 21 días</span>
            <h5>Guía definitiva para mejorar tu comprensión lectora en 21 días</h5>
            <p>Programa progresivo con técnicas de lectura activa, ejercicios de inferencia y estrategias de velocidad lectora. Para exámenes de admisión.</p>
            <div class="guide-steps-inline">
                <div class="guide-step-chip"><span>01</span> Diagnóstico</div>
                <div class="guide-step-chip"><span>02</span> Lectura activa</div>
                <div class="guide-step-chip"><span>03</span> Inferencia</div>
                <div class="guide-step-chip"><span>04</span> Simulacros</div>
            </div>
            <div class="guide-footer">
                <span class="guide-meta-sm"><i class="bi bi-bar-chart me-1"></i>Básico → Avanzado</span>
                <span class="btn-guia">Ver guía completa <i class="bi bi-arrow-right"></i></span>
            </div>
        </div>
        <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=320&h=200&fit=crop" class="guide-img" alt="Comprensión">
    </a>

</div>
</section>

{{-- ══════════ TIPS ══════════ --}}
<section style="background:#f8fafc;padding:70px 0">
<div class="container">
    <div class="section-label mb-1" style="color:#0f172a">Consejos rápidos</div>
    <div class="divider-gold mb-5"></div>

    <div class="tip-strip">
        <div class="tip-item">
            <div class="tip-icon">⏱️</div>
            <h6>Técnica Pomodoro</h6>
            <p>Estudia 25 min, descansa 5. Repite 4 veces y toma 20 minutos libres. Tu concentración mejora notablemente.</p>
        </div>
        <div class="tip-item">
            <div class="tip-icon">📝</div>
            <h6>Toma notas a mano</h6>
            <p>Escribir a mano activa más zonas del cerebro que tipear. Retención hasta 40% mayor según estudios.</p>
        </div>
        <div class="tip-item">
            <div class="tip-icon">🌙</div>
            <h6>Duerme bien</h6>
            <p>El sueño consolida la memoria. Estudiar y dormir bien es más efectivo que trasnochar repasando.</p>
        </div>
        <div class="tip-item">
            <div class="tip-icon">🧠</div>
            <h6>Enseña lo que aprendes</h6>
            <p>Explicar un tema a otro es la mejor prueba de que lo entendiste. Busca un compañero de estudio.</p>
        </div>
    </div>
</div>
</section>

{{-- ══════════ BANNER WHATSAPP ══════════ --}}
<section style="padding:70px 0;background:#fff">
<div class="container">
    <div class="wa-banner text-center py-5 px-4">
        <div class="section-label mb-2" style="color:#f59e0b">Orientación personalizada</div>
        <h4 class="text-white fw-bold mb-2 fs-4">¿Tienes dudas académicas?</h4>
        <p style="color:rgba(255,255,255,.4);font-size:.88rem;margin-bottom:28px">Comunícate directamente por WhatsApp y uno de nuestros docentes te orienta.</p>
        <a href="https://wa.me/51955148975" target="_blank" class="d-inline-flex align-items-center gap-3 text-decoration-none" style="background:#25d366;border-radius:50px;padding:12px 28px">
            <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" width="28">
            <span class="text-white fw-bold" style="font-size:1.05rem">955 148 975</span>
        </a>
        <p style="color:rgba(255,255,255,.25);font-size:.72rem;margin-top:14px">Lunes a Sábado · 8:00 am – 8:00 pm</p>
    </div>
</div>
</section>

@endsection
