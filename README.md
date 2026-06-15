# Academia Flores

Proyecto web académico desarrollado con **Laravel 12** para la gestión de cursos, inscripciones y biblioteca digital.

## 🌐 Sitio en producción

**[https://academia-flores.site.je/academia-laravel/public](https://academia-flores.site.je/academia-laravel/public)**

## ✨ Funcionalidades

- Página de inicio con presentación de la academia
- Catálogo de **cursos** con filtros por categoría
- Perfil de **docentes**
- **Biblioteca digital** con recursos educativos
- **Formulario de inscripción** (requiere cuenta de alumno)
- Panel de **administrador**: ver inscripciones y gestionar admins
- Autenticación con roles: `admin` y `alumno`

## 🛠 Tecnologías

- PHP 8.3 / Laravel 12
- MySQL
- Bootstrap 5 + Bootstrap Icons
- Google Fonts (Poppins)
- Blade Templates

## 🚀 Instalación local

```bash
git clone https://github.com/yoselin55/academia-laravel.git
cd academia-laravel
composer install
cp .env.example .env
php artisan key:generate
# Configura tu .env con los datos de tu BD local
php artisan migrate
php artisan serve
```

## 👤 Credenciales de prueba (admin)

- **Email:** yoselin.flores@tecsup.edu.pe
- **Contraseña:** yoselinf

## 📁 Estructura principal

```
app/
├── Http/Controllers/
│   ├── Admin/          # Controladores de administración
│   └── Auth/           # Autenticación Breeze
├── Models/             # User, Inscripcion, Alumno
resources/views/
├── admin/              # Vistas del panel admin
├── auth/               # Login, registro
├── layouts/            # Layout principal academia.blade.php
└── *.blade.php         # Vistas de cada sección
```

---

Desarrollado por **Yoselin Fabiola Flores Quispe**
