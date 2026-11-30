# CineLog - Diario Social de Cine (Arquitectura MVC en PHP)

Aplicación web social para amantes del cine desarrollada en PHP bajo el patrón **Modelo-Vista-Controlador (MVC)** partiendo de la estructura base `plantillaAW`. Permite explorar un catálogo de películas, puntuarlas, escribir reseñas (con aviso de spoilers), marcar favoritas y gestionar una lista personal de películas pendientes (*Watchlist*).

## Integrantes y Reparto de Responsabilidades
- **Miembro 1 (Usuarios y Arquitectura MVC / Coordinación Git):** Enrutador frontal (`index.php`), sistema de acceso (`AuthController`, `User`, `Seguridad`), vistas de autenticación/perfil y documentación.
- **Miembro 2 (Catálogo de Películas y BD):** Instalación (`install/consultas.php`), modelo `Pelicula`, `PeliculaController`, vistas del catálogo, ficha técnica, CRUD de administración e integración de `intervention/image`.
- **Miembro 3 (Reseñas y Funcionalidades Sociales):** Modelos y controladores de `Resena`, `Watchlist` y `Favorito`, vistas de reseñas/perfil público y estilos CSS responsive.

## Librería de Composer Utilizada
- **`intervention/image` (`^4.4`)**: Se utiliza en `src/View/ImageHelper.php` (invocada desde `PeliculaController` y `UserController`) para validar, recortar y redimensionar las imágenes subidas al servidor:
  - Pósteres de películas a **400x600 px** (`poster_*.jpg` en `media/img/`).
  - Avatares de perfil de usuario a **300x300 px** (`avatar_*.jpg` en `media/img/`).

## Diseño de la Base de Datos
Además de la tabla `users`, el instalador crea las siguientes tablas (todas con clave primaria `id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY`):
1. **`users`**: `id`, `login`, `password`, `name`, `surname1`, `surname2`, `email`, `foto_perfil`, `biografia`, `rol` (`user` / `admin`), `active`, `created_at`, `updated_at`.
2. **`peliculas`**: `id`, `titulo`, `director`, `anio`, `genero`, `poster`, `sinopsis`.
3. **`resenas`**: `id`, `user_id` (FK), `pelicula_id` (FK), `puntuacion`, `comentario`, `spoiler`, `fecha_vista`.
4. **`watchlist`**: `id`, `user_id` (FK), `pelicula_id` (FK), `fecha_anadida`.
5. **`favoritos`**: `id`, `user_id` (FK), `pelicula_id` (FK), `fecha_anadida`.

## Guía de Instalación y Despliegue en LAMP
Requisitos del servidor LAMP:
- Apache2, MySQL 8.0+ / MariaDB, PHP 8.3+ con extensiones `mysqli`, `mbstring` y `gd` habilitadas.
- Composer 2.

Pasos de despliegue:
1. Clonar el repositorio en el directorio raíz del servidor web (por ejemplo `/var/www/html/CineLog`):
   ```sh
   git clone <url-del-repositorio> CineLog
   cd CineLog
   ```
2. Instalar dependencias de Composer:
   ```sh
   composer install
   ```
3. Asegurar permisos de escritura para Apache (`www-data`) en `config/` (para generar `config/config.php`) y `media/img/` (para guardar pósteres y avatares):
   ```sh
   chmod -R 775 config media/img
   chown -R www-data:www-data config media/img
   ```
4. Crear una base de datos vacía en MySQL/MariaDB (por ejemplo `cinelog`).
5. Acceder desde el navegador a `install/install.php` (ej. `http://localhost/CineLog/install/install.php`), introducir los datos de conexión a MySQL y las credenciales del usuario administrador inicial, y pulsar **Instalar**.
6. Al finalizar, pulsar **Ir a CineLog** o acceder a `index.php`.

## Manual de Uso y Roles
- **Invitado (Visitante):** Puede explorar el catálogo, buscar por título/director, filtrar por género y año, ver fichas técnicas con la nota media, consultar perfiles públicos y registrarse o iniciar sesión.
- **Cinéfilo (`user`):** Puede registrar películas vistas con puntuación (1 a 5 en incrementos de 0.5) y reseña (con aviso de spoilers), editar/borrar sus propias reseñas, añadir/quitar películas de su *Watchlist* y *Favoritas*, y editar su perfil y avatar.
- **Administrador (`admin`):** Accede con las credenciales creadas durante la ejecución de `install/install.php`. Además de las funciones de cinéfilo, puede gestionar el CRUD completo de películas, moderar/eliminar cualquier reseña y cambiar roles o suspender cuentas desde el panel de usuarios.
