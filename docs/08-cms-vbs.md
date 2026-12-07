# Panel de contenido de VBS

En `/admin`, los editores administran el carrusel, las categorías y los proyectos, incluidas las galerías. Los proyectos nuevos son borradores por defecto. El identificador de cada ficha y categoría se fija al crearla para conservar sus enlaces. Una categoría con proyectos debe quedar vacía antes de eliminarla.

## Completar la información del cliente

Edita [config/vbs-content.php](../config/vbs-content.php) para actualizar la identidad, los datos corporativos, el contacto, los servicios, los testimonios autorizados y el aviso de privacidad. Los campos opcionales vacíos se omiten de la web. En `brand_colors` se pueden definir `ink`, `paper` y `accent` en formato hexadecimal de seis dígitos. `brand_fonts`, `brand_guide`, `logo_light` y `domain_preference` registran material de referencia para aplicar al diseño o al DNS cuando se apruebe.

En `service_photos`, indica una ruta relativa a `public` y un texto alternativo para cada servicio. En `quote_extra_fields` puedes añadir campos opcionales de texto con un identificador simple como `ciudad` y su etiqueta. Cambia el texto del aviso con `privacy_paragraphs`.

La primera migración del CMS importa el carrusel y los proyectos existentes. A partir de ese momento, edítalos desde el panel. Conserva en el almacenamiento las fotos del MVP para las fichas importadas.

## Probar en local

Con la base local configurada en `.env`, ejecuta `php artisan migrate`, `php artisan cms:editor administracion@example.com --owner`, `php artisan filament:assets` y `npm run build`. Después, pon `VBS_CMS_ENABLED=true` en el `.env` local e inicia el sitio con `php artisan serve`. El acceso está en `/admin/login`.

## Cuentas y recuperación sin correo ni SMS

Para crear cuentas desde Windows, abre PowerShell y conéctate por SSH con el comando que muestra hPanel. Una vez en el servidor, entra al dominio y selecciona el `artisan` de la versión publicada:

```bash
cd "$HOME/domains/tu-dominio"
artisan=".vbs-deploy/releases/$(cat .vbs-deploy/current)/artisan"
```

Para el alta, sustituye el correo de ejemplo por el de la persona y escribe su nombre cuando la terminal lo pida.

```bash
# Administrador inicial con acceso a Equipo.
php "$artisan" cms:editor administracion@example.com --owner --generate-password

# Editor adicional para carrusel y proyectos.
php "$artisan" cms:editor editor@example.com --generate-password
```

Cada alta muestra una contraseña independiente del nombre y correo. Se guarda en la base como hash, vence en 24 horas y debe cambiarse al iniciar sesión. Copia y entrega la clave por un canal privado. Si el correo ya existe, para emitir otra clave usa `php "$artisan" cms:editor editor@example.com --reset-password --generate-password`. El comando conserva el rol de la cuenta.

- Para dar permisos de administración a un editor existente sin cambiarle su contraseña, ejecuta `php "$artisan" cms:editor administracion@example.com --owner`.
- El administrador abre **Equipo → Agregar editor**, registra el nombre y el correo de acceso, muestra la clave generada y la copia antes de guardar. Verifica la identidad de la persona y entrega la clave por un canal privado. La clave temporal vence a las 24 horas. Al entrar con ella, la persona debe elegir una contraseña propia y volver a iniciar sesión.
- Para recuperar una cuenta de editor, usa **Equipo → Restablecer clave**. La clave nueva invalida la anterior. Si el usuario puede entrar, puede cambiar su propia contraseña desde **Mi cuenta**.
- Para recuperar una cuenta administradora, usa el acceso a terminal del alojamiento y ejecuta `php "$artisan" cms:editor administracion@example.com --reset-password`. Esa operación solicita la contraseña nueva sin mostrarla. La opción **Suspender** del panel retira el acceso a un editor hasta que el administrador emita otra clave.

## Activar en Hostinger

1. Crea la base MariaDB y su usuario en hPanel. En el `.env` persistente de `vbs-app`, configura `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` con los valores del panel. Mantén `APP_DEBUG=false` y revisa que PHP web y PHP por SSH tengan `pdo_mysql` y GD con WebP. Para admitir los 8 MB por foto, configura `upload_max_filesize` de al menos 8 MB y `post_max_size` superior.
2. Publica el código con [el flujo de GitHub Actions](07-despliegue-hostinger.md). Deja `VBS_CMS_ENABLED=false` durante esa primera publicación, mientras preparas la base de datos.
3. Desde SSH, entra en la carpeta del dominio y ejecuta lo siguiente con el correo de la persona administradora. El comando pide el nombre y genera su contraseña temporal.

   ```bash
   artisan=".vbs-deploy/releases/$(cat .vbs-deploy/current)/artisan"
   php "$artisan" migrate --force
   php "$artisan" cms:editor administracion@example.com --owner --generate-password
   ```

4. Cambia `VBS_CMS_ENABLED=true` en `vbs-app/.env`. Si existen cachés de configuración o rutas, límpialas con `php "$artisan" config:clear` y `php "$artisan" route:clear`. Abre `/admin/login` por HTTPS y verifica la publicación de una ficha y una diapositiva. Las publicaciones posteriores aplican las migraciones pendientes cuando el CMS está activo.
5. Para retirar el acceso a una cuenta, ejecuta `php "$artisan" cms:editor editor@example.com --revoke`.

## Fotografías y copias

- Cada carga JPEG, PNG o WebP de hasta 8 MB y 12 megapíxeles genera dos WebP. El lado mayor se limita a 720 px para móviles y tarjetas, y a 1600 px para proyectos o 1920 px para el carrusel. Se conserva la proporción, se corrige la orientación EXIF de JPEG si está disponible y los WebP no incluyen los metadatos del archivo fuente. Conserva los originales en el archivo del equipo.
- Los archivos se guardan en `vbs-app/storage/app/cms` y la base de datos guarda sus referencias. Las rutas públicas comprueban que la foto pertenezca a un contenido publicado y permiten una caché de cinco minutos. Si el CDN del alojamiento sobrescribe ese tiempo, purga la URL al retirar una foto.
- Para ver cuántos archivos sin referencias se pueden liberar después de 48 horas, ejecuta `php "$artisan" cms:prune-images`. Añade `--delete` para borrarlos. Mantén una copia conjunta de la base de datos y `vbs-app/storage`. Ambos sobreviven a los despliegues de código.
