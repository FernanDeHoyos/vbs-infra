# VBS Infraestructura y Diseño

Sitio público en PHP, Laravel 12 y Blade. Usa Tailwind CSS 4 para el diseño, Alpine.js para el carrusel y el comparador, y GSAP para las animaciones. El portafolio incluye filtros, paginación y fichas con galerías y comparativas.

## Desarrollo local

Requiere PHP 8.2 o superior compatible con Laravel 12, Composer y Node.js 22.12 o superior para compilar con Vite. Para el hosting, la arquitectura plantea PHP 8.3 o 8.4. El sitio público funciona sin base de datos ni Docker.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm ci
npm run build
php artisan serve
```

Abre `http://127.0.0.1:8000`. Si ya tienes un `.env` con una clave válida, conserva ambos. Durante el desarrollo puedes ejecutar `npm run dev` en otra terminal para recargar cambios. Ejecuta `php artisan test` para verificar rutas públicas, filtros, paginación y cotización.

## Contenido y futuro panel

- `config/vbs.php` contiene servicios, contacto, diapositivas, categorías y proyectos de arranque.
- `app/Services/PublicPortfolio.php` consulta el catálogo publicado. Cuando se incorpore persistencia, esta capa puede leer proyectos desde modelos Eloquent con el mismo contrato para las vistas.
- `routes/web.php` contiene las rutas públicas. El listado está en `/proyectos` y preserva el filtro y la página al volver desde una ficha.
- Filament 5 está instalado mediante Composer. La activación del panel con `php artisan filament:install --panels`, su autenticación y las políticas por módulo quedan para la fase de administración.
- `storage/app/public/mvp/` contiene ocho WebP del material entregado por VBS. Los medios quedan fuera de Git. Para otro entorno, transfiere esos archivos por separado conservando sus nombres. Laravel sirve estas imágenes de arranque desde el disco local.
- `public/images/` contiene las visualizaciones generadas para el carrusel en versiones panorámicas y móviles. El carrusel las identifica como imágenes conceptuales y el portafolio usa las fotos suministradas por VBS.

## Cotización y publicación

Define `VBS_QUOTE_RECIPIENT`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` y `MAIL_FROM_ADDRESS`. Configura `MAIL_SCHEME` según el proveedor SMTP. Con el destinatario vacío, el formulario ofrece WhatsApp como canal alternativo. Las cotizaciones se envían por correo y los datos del formulario no se guardan en una base de datos.

En hosting, incluye `public/build/` del paso `npm run build`, apunta el document root a `public/`, configura el dominio HTTPS en `APP_URL`, activa `SESSION_SECURE_COOKIE=true` y mantén `APP_DEBUG=false`. Quedan pendientes la comprobación de Hostinger, una prueba de recepción con SMTP real, la aprobación del aviso de privacidad por VBS y la configuración de Analytics y Search Console cuando se disponga de accesos.

Para Hostinger, la [guía de despliegue automático](docs/07-despliegue-hostinger.md) explica la primera instalación en el dominio temporal y la activación de GitHub Actions para las siguientes versiones.

La documentación original se conserva en [docs](docs/), con los identificadores RF, RN, CU y HU.
