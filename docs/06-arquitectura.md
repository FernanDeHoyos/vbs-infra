# 06 · Arquitectura y decisiones técnicas
**Versión:** 0.1.0 · Borrador técnico

## Stack propuesto
Laravel 12, PHP 8.3/8.4, Blade, Tailwind CSS 4, Alpine.js, GSAP, Swiper.js, Vite, MySQL/MariaDB y Filament 5 si se contrata panel. Git para versionamiento. Versiones exactas y compatibilidad de dependencias se validarán antes de instalar; revisar soporte de seguridad vigente de Laravel y preferir una versión soportada durante la operación.

## DA-001 · Almacenamiento local
Aceptada como dirección de diseño. Disco `public` de Laravel, raíz `storage/app/public`, acceso público mediante `public/storage` (enlace simbólico si disponible). No S3 ni Cloudinary. Usar rutas relativas y UUID; optimizar con Intervention Image o biblioteca compatible. No guardar imágenes en Git. Mantener archivos persistentes entre despliegues.

```text
storage/app/public/
  carousel/<uuid>.webp
  projects/<id>/cover/<uuid>.webp
  projects/<id>/gallery/<uuid>.webp
  projects/<id>/comparisons/<uuid>.webp
  services/<uuid>.webp
  testimonials/<uuid>.webp
```

Flujo de reemplazo: validar → optimizar → guardar nuevo → confirmar transacción de BD → comprobar referencias → eliminar anterior. El sistema de archivos no participa en la transacción SQL: aplicar compensación ante fallos y registrar limpiezas pendientes. Proponer comando Artisan manual de reconciliación con modo de simulación y periodo de gracia para huérfanos; no borrar subidas activas. No requiere cola ni cron para el flujo normal.

## DA-002 · Monolito modular
Propuesta: una aplicación y una BD, con módulos lógicos y vistas públicas separadas de recursos Filament. Sin API independiente, microservicios ni SPA. Los contenidos públicos no dependen de que su módulo administrativo esté activo.

```mermaid
flowchart TD
 P[Visitante] --> B[Blade + Tailwind + Alpine]
 A[Administrador] --> F[Filament]
 B --> L[Laravel: controladores y servicios]
 F --> L
 L --> M[(MySQL / MariaDB)]
 L --> S[Disco local público]
 L --> E[Correo SMTP]
```

## DA-003 · Autorización modular
Propuesta: configuración técnica de módulos habilitados, roles y políticas Laravel. Filament muestra recursos autorizados y aplica autorización en servidor. No desarrollar un sistema de facturación ni gestión comercial de licencias. Panel técnico de habilitación no necesario inicialmente.

## DA-004 · Interfaz pública
Renderizado servidor para SEO, JS progresivo para carrusel, comparativas y animaciones. Imágenes responsivas, carga diferida fuera del primer pantallazo, respeto a `prefers-reduced-motion`. No usar animaciones que bloqueen navegación.

## Estructura orientativa
```text
app/Models/
app/Http/Controllers/
app/Services/Media/
app/Policies/
app/Filament/Resources/
config/vbs.php
resources/views/{layouts,components,pages}/
resources/{css,js}/
database/{migrations,seeders}/
tests/{Feature,Unit}/
docs/
```

## Hostinger Business: comprobaciones previas
- PHP disponible y extensiones requeridas por Laravel, Filament y procesamiento WebP (GD o Imagick).
- SSH, Composer, versión CLI de PHP, MySQL/MariaDB y límites de memoria/subida.
- Document root apuntando a `public/`; nunca exponer `.env`, `vendor` o raíz del proyecto. Si no es configurable, diseñar despliegue alternativo seguro antes de continuar.
- Permisos de escritura, enlace simbólico o alternativa segura, persistencia de archivos y capacidad de almacenamiento.
- SMTP, SSL, copias de seguridad y restauración. Compilar assets localmente si Node no está disponible en producción.

## Modelo conceptual pendiente de detalle
User, ModuleSetting (o configuración), Slide, Service, Project, Category, ProjectImage, Comparison, Testimonial, ContactSetting. No almacenar cotizaciones en BD inicialmente salvo aprobación; envío por correo. Definir relaciones, índices y borrado antes de crear migraciones.

## Seguridad y despliegue
HTTPS, CSRF, políticas, validación de servidor, rate limiting, contraseñas con hash del framework, APP_DEBUG=false en producción, secretos fuera de Git, archivos subidos no ejecutables. Respaldar BD y multimedia antes de migraciones y despliegues. Verificar rutas públicas, permisos, envío de correo y reemplazo de imágenes tras publicar.
