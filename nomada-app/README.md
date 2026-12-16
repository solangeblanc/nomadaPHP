# Nómada: sistema de reservas turísticas

Aplicación web de reservas de excursiones en Argentina, desarrollada con Laravel 12 y MySQL. Es un proyecto de portfolio que muestra autenticación con roles, base de datos relacionales, formularios con validación, control de cupos en tiempo real, comprobantes en PDF, envío de correos, estadísticas, mapa interactivo y una interfaz bilingüe.

## Funcionalidades

### Para clientes
- **Listado de excursiones** con búsqueda, filtros por precio, duración y fecha, y carrusel de fotos en cada tarjeta.
- **Mapa de destinos** con marcadores por provincia: al tocar uno, se accede a las excursiones de esa zona.
- **Cupos por fecha** calculados en tiempo real, con el botón de reserva bloqueado cuando no hay lugares.
- **Reserva de excursiones** con control de cupos para evitar sobreventa.
- **Pantalla de confirmación** con el código de reserva, los datos y el comprobante.
- **Mis reservas** en tarjetas, con foto, fecha, estado, comprobante y cancelación.
- **Comprobante en PDF** y **email de confirmación** con el PDF adjunto.
- **Reseñas con estrellas**, disponibles una vez realizada la excursión.
- **Favoritos** guardados por cliente.
- **Detalle de excursión** con galería de fotos, lista de servicios incluidos, compartir por WhatsApp, copiar link y ver la ubicación en el mapa.
- **Barra de reserva fija** al hacer scroll.
- **Formulario de contacto.**
- **Modo oscuro** y **versión en inglés** (selector ES / EN).

### Para administradores
- Alta, edición, desactivación y eliminación de excursiones.
- Versión en inglés de cada excursión, foto y lista de servicios incluidos.
- Gestión del estado de las reservas (confirmada, pendiente, cancelada).
- **Panel de estadísticas:** reservas confirmadas y canceladas, ingresos, ticket promedio, calificación promedio, gráfico de los últimos 6 meses y ranking de excursiones.
- **Exportación de reservas a CSV**, compatible con Excel.
- **Lectura de mensajes de contacto**, con marca de leído.

### API
- `GET /api/excursiones`: listado de excursiones en formato JSON.

## Tecnologías

- PHP 8.3 y Laravel 12
- MySQL
- Blade y Tailwind CSS (desde CDN)
- Leaflet y OpenStreetMap (mapa de destinos)
- DomPDF (comprobantes en PDF)
- Laravel Breeze (registro e inicio de sesión)
- Laravel Sanctum (autenticación de la API)

## Requisitos

- PHP 8.2 o superior, con las extensiones `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype` y `curl`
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

   En Windows (PowerShell) usar `Copy-Item .env.example .env` en lugar de `cp`.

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

El mapa necesita conexión a internet para cargar las capas de OpenStreetMap y Leaflet.

## Correo electrónico

Por defecto, `MAIL_MAILER=log`: los emails no se envían, sino que se guardan en `storage/logs/laravel.log`. Para enviarlos de verdad, configurar las variables `MAIL_*` del archivo `.env` con los datos de un servidor SMTP (por ejemplo, Gmail con una contraseña de aplicación). Nunca subir el `.env` con esos datos.

## Usuarios de prueba

Estos usuarios se crean con el seeder. Son solo para demostración.

| Tipo          | Email                 | Contraseña     |
|---------------|-----------------------|----------------|
| Administrador | admin@nomada.test     | Password123!   |
| Cliente       | cliente@nomada.test   | Password123!   |

## Idiomas

El idioma se cambia desde el selector del menú. Los textos de la interfaz están escritos en español y sus traducciones están en `lang/en.json`. Los títulos y descripciones de las excursiones tienen su propia versión en inglés, que se carga desde el panel de administración.

## Fotos

Las fotos de las excursiones están en `public/fotos/excursiones/`. Para agregar más, copiar el archivo a esa carpeta, usar nombres sin espacios ni tildes y asociarlo a la excursión desde la base de datos (tabla `imagenes_excursion`).

## Estructura principal

- `app/Http/Controllers`: lógica de cada sección (inicio, reservas, reseñas, favoritos, contacto, administración y comprobantes).
- `app/Models`: modelos `Excursion`, `Destino`, `ImagenExcursion`, `Reserva`, `Resena`, `Favorito`, `Mensaje` y `User`.
- `app/Mail`: email de confirmación de reserva.
- `app/Http/Middleware/CambiarIdioma.php`: aplica el idioma elegido por el usuario.
- `database/migrations` y `database/seeders`: estructura de la base y datos de prueba.
- `resources/views`: plantillas Blade. `layouts/nomada.blade.php` es el marco común y `partials/` contiene el carrusel y la galería.
- `lang/en.json`: traducciones al inglés.

## Aviso

Es un proyecto de demostración. Antes de usarlo en un entorno real, cambiar las contraseñas de prueba, configurar un servicio de correo, revisar la seguridad de la aplicación y reemplazar las fotos por imágenes con licencia de uso. Los pagos no están implementados: las reservas se confirman sin cobro en línea.

## Autora

Desarrollado por **Solange Blanc**.
