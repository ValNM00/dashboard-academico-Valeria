# Dashboard Académico — Gestión de Notas

Aplicación web tipo Dashboard para el control de notas de estudiantes de una asignatura universitaria.

## Tecnologías

- HTML5 / CSS3 / JavaScript (Vanilla, con `fetch` / AJAX)
- PHP (backend, API REST simple con PDO)
- MySQL vía phpMyAdmin

## Estructura del proyecto

```
dashboard-academico/
├── index.php              # Panel de Inicio (estadísticas + historial reciente)
├── estudiantes.php         # CRUD de estudiantes
├── materias.php            # CRUD de materias
├── calificaciones.php      # CRUD de calificaciones (cálculo automático de nota final)
├── config/
│   └── db.php              # Conexión PDO a MySQL
├── api/
│   ├── estudiantes.php     # Endpoints GET/POST/PUT/DELETE
│   ├── materias.php
│   ├── calificaciones.php
│   └── stats.php           # Estadísticas para el panel de inicio
├── assets/
│   ├── css/style.css       # Estilos del dashboard
│   └── js/script.js        # Funciones JS compartidas
├── includes/
│   ├── sidebar.php         # Menú lateral (Inicio, Estudiantes, Materias, Calificaciones)
│   └── header.php          # Barra superior
└── sql/
    └── dashboard_academico.sql   # Script para crear la BD + datos de ejemplo
```

## Instalación local (XAMPP / WAMP / Laragon)

1. Copia la carpeta `dashboard-academico` dentro de `htdocs` (XAMPP) o `www` (WAMP).
2. Abre **phpMyAdmin** → pestaña **Importar** → selecciona `sql/dashboard_academico.sql` → Ejecutar.
   Esto crea la base `dashboard_academico` con las 3 tablas y datos de ejemplo.
3. Revisa `config/db.php` y ajusta usuario/clave de MySQL si no usas los valores por defecto (`root` / sin clave).
4. Abre el navegador en: `http://localhost/dashboard-academico/index.php`

## Base de datos

**ESTUDIANTES**: id (PK), nombre, cedula, telefono, correo, pais

**MATERIAS**: id (PK), ncurso, cuatrimestre, anio, docente

**CALIFICACIONES**: id (PK), estudiante_id (FK), materia_id (FK), devocionales, cotidianos, complementarios, proyectos, **nota_final** (columna calculada automáticamente por MySQL: `(devocionales + cotidianos + complementarios + proyectos) / 4`)

## Funcionalidades implementadas

- ✅ Diseño tipo Dashboard con menú lateral (Inicio, Estudiantes, Materias, Calificaciones)
- ✅ Registrar, editar y eliminar estudiantes
- ✅ Registrar, editar y eliminar materias
- ✅ Registrar, editar y eliminar calificaciones
- ✅ Cálculo automático de la nota final (en la BD y también en vivo en el formulario)
- ✅ Historial de notas (panel de inicio + página de calificaciones)
- ✅ Estadísticas generales (total de estudiantes, materias, notas y promedio general)

## Publicar en línea

Opciones gratuitas para desplegar PHP + MySQL:
- [InfinityFree](https://infinityfree.net/)
- [000webhost](https://www.000webhost.com/)
- [Railway](https://railway.app/) o [Render](https://render.com/) (con un contenedor PHP + MySQL)

Pasos generales:
1. Sube los archivos por FTP o Git.
2. Crea la base de datos MySQL en el panel del hosting e importa `sql/dashboard_academico.sql`.
3. Actualiza `config/db.php` con las credenciales que te da el hosting.
4. Sube el proyecto también a un repositorio de GitHub y comparte el link junto con la URL pública.
