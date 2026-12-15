# NÓMADA — Sistema de reservas turísticas
Aplicación web en español para administrar destinos, excursiones y reservas.

## Stack
- PHP 8.2+
- Laravel 12
- MySQL 8 / MariaDB
- Laravel Breeze (autenticación Blade)
- Laravel Sanctum (API)
- Spatie Laravel Permission (roles y permisos)
- barryvdh/laravel-dompdf (comprobantes PDF)
- Pest (pruebas)

## Requisitos en Windows
1. XAMPP o Laragon con PHP 8.2+ y MySQL.
2. Composer 2.
3. Node.js LTS y npm (para compilar los recursos de Breeze).
4. Visual Studio Code recomendado.

En PHP habilitá `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `curl`.

## Instalación
1. Descomprimí esta carpeta donde quieras, por ejemplo `C:\Proyectos\Sistema-Reservas-Turisticas`.
2. Iniciá MySQL desde XAMPP/Laragon.
3. En phpMyAdmin creá una base vacía llamada `nomada_reservas` con cotejamiento `utf8mb4_unicode_ci`.
4. Abrí PowerShell en esta carpeta.
5. Ejecutá:
   ```powershell
   Set-ExecutionPolicy -Scope Process Bypass
   .\instalar.ps1
   ```
6. Cuando termine, abrí `nomada-app\.env` y comprobá estos valores:
   ```
   APP_NAME="Nómada"
   APP_LOCALE=es
   APP_FALLBACK_LOCALE=es
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nomada_reservas
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Si tu MySQL tiene contraseña, escribila en `DB_PASSWORD`.
7. En PowerShell:
   ```powershell
   cd nomada-app
   php artisan key:generate
   php artisan migrate --seed
   npm run build
   php artisan serve
   ```
8. Abrí http://127.0.0.1:8000

## Usuarios de demostración
- Administración: `admin@nomada.test` / `Password123!`
- Cliente: `cliente@nomada.test` / `Password123!`

Cambiá ambas contraseñas antes de publicar o desplegar el sistema.

## Qué podés probar
- Registrarte e iniciar sesión.
- Explorar y buscar excursiones.
- Ver el detalle de una excursión.
- Reservar una fecha y cantidad de personas.
- Consultar y cancelar tus reservas.
- Descargar el comprobante PDF.
- Como administrador: crear, editar, activar/desactivar y eliminar excursiones; consultar y cambiar el estado de reservas.
- Consultar endpoints JSON en `/api/excursiones` y `/api/mis-reservas` (el segundo requiere token Sanctum).

## Base de datos local
La base queda en MySQL de tu computadora. No necesitás internet ni hosting para usarla, salvo la descarga inicial de dependencias. phpMyAdmin sirve para inspeccionar tablas; Laravel crea las tablas con migraciones y carga ejemplos con seeders.

Cada proyecto tendrá su propia base. Para este proyecto usamos `nomada_reservas`.

## Comandos útiles
- `php artisan migrate:status` ver migraciones.
- `php artisan migrate:fresh --seed` borrar y recrear todas las tablas y datos (¡elimina tus datos!).
- `php artisan route:list` listar rutas.
- `php artisan test` ejecutar pruebas.
- `php artisan storage:link` crear enlace de archivos públicos.

## Estructura principal
- `app/Models`: modelos y relaciones Eloquent.
- `app/Http/Controllers`: lógica de solicitudes.
- `database/migrations`: estructura de tablas.
- `database/seeders`: datos iniciales.
- `resources/views`: páginas Blade en español.
- `routes/web.php`: páginas web.
- `routes/api.php`: API JSON.

## Seguridad y publicación
No subas `.env`, contraseñas ni claves a GitHub. El `.env.example` sí se versiona.
Esta versión es una aplicación demostrativa de portfolio. Para producción real agregá verificación de correo, recuperación de contraseña configurada, protección anti-spam, política de privacidad, backups, monitoreo, pasarela de pago y revisión de seguridad.
