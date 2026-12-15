# Nómada: sistema de reservas turísticas

Aplicación web de reservas de excursiones, hecha con Laravel 12 y MySQL. Es un proyecto de portfolio: muestra autenticación con roles, base de datos, formularios, PDFs, correo, estadísticas y una interfaz bilingüe.

## Funcionalidades

### Para clientes
- Listado de excursiones con búsqueda, filtros por precio, duración y fecha.
- Cupos disponibles por fecha, calculados en tiempo real.
- Reserva de excursiones con control de cupos.
- Comprobante en PDF y email de confirmación con el PDF adjunto.
- Mis reservas, con cancelación.
- Reseñas con estrellas, disponibles después de la fecha de la excursión.
- Favoritos.
- Compartir por WhatsApp, copiar link y ver la ubicación en el mapa.
- Sección "Qué incluye" y barra de reserva fija al hacer scroll.
- Formulario de contacto.
- Modo oscuro y versión en inglés (ES / EN).

### Para administradores
- Alta, edición, desactivación y eliminación de excursiones.
- Versión en inglés de cada excursión, foto y lista de servicios incluidos.
- Estado de las reservas (confirmada, pendiente, cancelada).
- Panel de estadísticas: ingresos, ticket promedio, calificación promedio, gráfico de los últimos 6 meses y ranking de excursiones.
- Exportación de reservas a CSV (compatible con Excel).
- Lectura de mensajes de contacto.

### API
- `GET /api/excursiones`: listado de excursiones en formato JSON.

## Tecnologías

- PHP 8.3 y Laravel 12
- MySQL
- Blade y Tailwind CSS (desde CDN)
- DomPDF (comprobantes en PDF)
- Laravel Breeze (registro e inicio de sesión)
- Laravel Sanctum (autenticación de la API)

## Requisitos

- PHP 8.2 o superior, con las extensiones habituales de Laravel (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `curl`)
- Composer 2
- Node.js LTS
- MySQL (por ejemplo, con XAMPP o Laragon)

## Instalación

1. Clonar el repositorio y entrar a la carpeta:

   ```bash
   git clone https://github.com/TU_USUARIO/nomada.git
   cd nomada/nomada-app
   ```

2. Instalar las dependencias de PHP y de JavaScript:

   ```bash
   composer install
   npm install
   npm run build
   ```

3. Crear el archivo de configuración y la clave de la aplicación:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   En Windows (PowerShell) se usa `Copy-Item .env.example .env` en lugar de `cp`.

4. Crear una base de datos vacía en MySQL llamada `nomada_reservas` (por ejemplo, desde phpMyAdmin) y configurar el archivo `.env`:

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nomada_reservas
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Crear las tablas y cargar los datos de prueba:

   ```bash
   php artisan migrate --seed
   ```

6. Crear el enlace para las imágenes y arrancar el servidor:

   ```bash
   php artisan storage:link
   php artisan serve --port=8001
   ```

7. Abrir http://127.0.0.1:8001 en el navegador.

## Correo electrónico

Por defecto, `MAIL_MAILER=log`: los emails no se envían, sino que se guardan en `storage/logs/laravel.log`. Para enviarlos de verdad, configurar las variables `MAIL_*` del archivo `.env` con los datos de un servidor SMTP (por ejemplo, Gmail con una contraseña de aplicación). Nunca subir el `.env` con esos datos.

## Usuarios de prueba

Estos usuarios se crean con el seeder. Son solo para demostración.

| Tipo          | Email                 | Contraseña     |
|---------------|-----------------------|----------------|
| Administrador | admin@nomada.test     | Password123!   |
| Cliente       | cliente@nomada.test   | Password123!   |

## Idiomas

El idioma se cambia con los botones ES / EN del menú. Los textos de la interfaz están escritos en español y sus traducciones están en `lang/en.json`. Los títulos y descripciones de las excursiones tienen su propia versión en inglés, que se carga desde el panel de administración.

## Estructura principal

- `app/Http/Controllers`: lógica de cada sección (inicio, reservas, reseñas, favoritos, contacto, administración, comprobantes).
- `app/Models`: modelos `Excursion`, `Destino`, `Reserva`, `Resena`, `Favorito`, `Mensaje` y `User`.
- `app/Mail`: email de confirmación de reserva.
- `app/Http/Middleware/CambiarIdioma.php`: aplica el idioma elegido por el usuario.
- `database/migrations` y `database/seeders`: estructura de la base y datos de prueba.
- `resources/views`: plantillas Blade, incluido el layout común `layouts/nomada.blade.php`.
- `lang/en.json`: traducciones al inglés.

## Aviso

Es un proyecto de demostración. Antes de usarlo en un entorno real, cambiar las contraseñas de prueba, configurar un servicio de correo y revisar la seguridad de la aplicación. Los pagos no están implementados: las reservas se confirman sin cobro en línea.
