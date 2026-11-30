# CineLog - Catálogo y Reseñas de Cine (Arquitectura MVC en PHP)

Aplicación web para amantes del cine desarrollada en PHP bajo el patrón **Modelo-Vista-Controlador (MVC)** partiendo de la estructura base `plantillaAW`. Permite explorar un catálogo de películas, filtrarlas por título, director, género o año, puntuarlas, escribir reseñas con fecha de visionado y gestionar una lista personal de películas pendientes (*Watchlist*).

## Características Principales

* **Catálogo y Búsqueda Avanzada:** Vista principal con las películas mejor valoradas, estrenos añadidos recientemente, catálogo completo y actividad reciente de la comunidad, además de buscador y filtros por género y año.

* **Fichas Técnicas y Reseñas:** Visualización de póster, sinopsis, director, año, género, puntuación media calculada y listado de críticas de los usuarios (con puntuación de 1 a 5 estrellas en incrementos de 0.5 y fecha de visionado).

* **Watchlist Personal:** Posibilidad de añadir o quitar películas pendientes de ver con un solo clic desde el catálogo, la ficha técnica o la vista *Mi Watchlist*.

* **Gestión de Usuarios y Seguridad:** Registro e inicio de sesión con contraseñas cifradas (`password_hash`), control de acceso por roles (`user` y `admin`), edición de perfil con avatar y protección frente a CSRF e inyección SQL.

* **Panel de Administración:** Gestión completa (CRUD) del catálogo de películas, moderación de reseñas y administración de cuentas de usuario (cambio de rol y activación/suspensión).

## Estructura del Proyecto

```
CineLog/
├── config/                  # Archivo de configuración generado por el instalador (config.php)
├── css/
│   └── styles.css           # Hoja de estilos responsive
├── install/
│   ├── consultas.php        # Esquema SQL de tablas y datos iniciales de ejemplo
│   └── install.php          # Asistente web de instalación y creación del administrador
├── js/
│   └── script.js            # Validación de formularios en cliente mediante expresiones regulares
├── media/
│   └── img/                 # Imágenes por defecto (defaultPoster.png, genericUser.png) y subidas
├── src/
│   ├── Controller/          # Controladores MVC (Auth, Pelicula, Resena, User, Watchlist)
│   ├── Database/            # Conexión y capa de acceso a datos MySQLi (Database.php)
│   ├── Model/               # Modelos y reglas de validación (Pelicula, Resena, User, Watchlist)
│   ├── Seguridad/           # Gestión de sesiones, autenticación, roles y tokens CSRF
│   └── View/                # Motor de plantillas (View.php) y procesado de imágenes (ImageHelper.php)
├── templates/               # Vistas PHP organizadas por módulo (auth, movies, reviews, users, watchlist)
├── composer.json            # Dependencias del proyecto y autoloading PSR-4
└── index.php                # Controlador frontal (Front Controller)

```

## Librería de Composer Utilizada

* **`intervention/image` (`3.*`)**: Utilizada en `src/View/ImageHelper.php` (invocada desde `PeliculaController` y `UserController`) mediante el driver GD para validar (JPG, PNG o WEBP de máximo 3 MB), recortar y redimensionar las imágenes subidas:

  * **Pósteres de películas:** redimensionados a **400×600 px** (`poster_*.jpg` en `media/img/`).

  * **Avatares de perfil:** redimensionados a **300×300 px** (`avatar_*.jpg` en `media/img/`).

## Guía de Instalación y Despliegue

### Requisitos del Servidor

* Servidor web **Apache2** (o entorno LAMP/XAMPP/Docker equivalente).

* **PHP 8.1+** (recomendado PHP 8.3) con las extensiones **`mysqli`**, **`mbstring`** y **`gd`** habilitadas.

* **MySQL 8.0+** o **MariaDB**.

* **Composer 2**.

### Pasos de Instalación

1. Clonar o copiar el proyecto en el directorio público del servidor web (por ejemplo `/var/www/html/CineLog`):

   ```sh
   git clone <url-del-repositorio> CineLog
   cd CineLog
   ```

2. Instalar las dependencias de Composer:

   ```sh
   composer install
   ```

   > **Nota si falla Composer por `ext-mysqli` o conflictos de dependencias:**  
   > En algunos equipos (especialmente cuando se ejecuta Composer desde una terminal fuera del contenedor Docker o en entornos donde el PHP de línea de comandos —CLI— no tiene activada la extensión `mysqli` aunque Apache sí la tenga), Composer puede bloquear la instalación o generar un `vendor/autoload.php` incompleto. En esos casos, regenera las dependencias ejecutando:
   > ```sh
   > composer require "intervention/image:3.*" -W --ignore-platform-req=ext-mysqli
   > ```
   > * `"intervention/image:3.*"`: instala la versión compatible de la librería de procesamiento de imágenes y regenera el autoload PSR-4 (`PlantillaAW\`).
   > * `-W` (`--with-all-dependencies`): actualiza también las dependencias internas necesarias (como `intervention/gif`).
   > * `--ignore-platform-req=ext-mysqli`: permite a Composer completar la instalación aunque el PHP de consola no tenga cargada la extensión `mysqli`.

3. Conceder permisos de escritura al servidor web en las carpetas `config/` (para crear `config.php`) y `media/img/` (para almacenar pósteres y avatares):

   ```sh
   chmod -R 775 config media/img
   chown -R www-data:www-data config media/img
   ```

4. Crear una base de datos vacía en MySQL/MariaDB (por ejemplo `cinelog`).

5. Abrir en el navegador la ruta `install/install.php` (por ejemplo `http://localhost/CineLog/install/install.php`), rellenar los datos de conexión a la base de datos y las credenciales del usuario administrador inicial, y pulsar **Instalar**.

6. Una vez finalizada la instalación, hacer clic en **Ir a CineLog** o acceder a `index.php`.

## Diseño de la Base de Datos

El instalador (`install/install.php`) crea automáticamente las siguientes tablas en MySQL/MariaDB:

1. **`users`**: `id`, `login`, `password`, `name`, `surname1`, `surname2`, `email`, `foto_perfil`, `biografia`, `rol` (`user` / `admin`), `active`, `created_at`, `updated_at`.

2. **`peliculas`**: `id`, `titulo`, `director`, `anio`, `genero`, `poster`, `sinopsis`.

3. **`resenas`**: `id`, `user_id` (FK), `pelicula_id` (FK), `puntuacion`, `comentario`, `fecha_vista` *(restricción única por usuario y película)*.

4. **`watchlist`**: `id`, `user_id` (FK), `pelicula_id` (FK), `fecha_anadida` *(restricción única por usuario y película)*.

## Roles y Manual de Uso

* **Visitante (No autenticado):** Puede navegar por el catálogo, buscar por título o director, filtrar por género y año, consultar fichas técnicas con su nota media y leer las reseñas de la comunidad.

* **Usuario Registrado (`user`):** Además de las opciones de visitante, puede publicar, editar y eliminar sus propias reseñas, gestionar su lista de pendientes (*Mi Watchlist*) y actualizar sus datos personales, biografía, contraseña y foto de perfil.

* **Administrador (`admin`):** Dispone de acceso completo al menú de administración para crear, editar y eliminar películas del catálogo, moderar y eliminar cualquier reseña de la comunidad, y gestionar los usuarios registrados (cambiar roles entre `user`/`admin` o suspender/activar cuentas).
