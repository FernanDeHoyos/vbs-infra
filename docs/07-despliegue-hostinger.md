# Despliegue automático de VBS en Hostinger

Para activar la edición de carrusel y proyectos, sigue la [guía del panel de contenido](08-cms-vbs.md) después de publicar el código.

GitHub Actions ejecuta las pruebas de Laravel y compila Vite en cada cambio de `main`. Cuando está configurado `HOSTINGER_SITE_URL`, un push o una ejecución manual desde `main` también publica la versión y comprueba la portada, el portafolio y `/up`. Los pull requests ejecutan las pruebas y la compilación.

## Primera instalación

1. En hPanel, crea un sitio **PHP/HTML personalizado**, elige **Usar dominio temporal** y empieza vacío. Selecciona PHP 8.3 o 8.4 con las extensiones de Laravel y Filament, incluido `intl` y `zip`.
2. Extrae el paquete inicial de VBS en la carpeta del dominio temporal. `public_html/` y `vbs-app/` deben quedar como carpetas hermanas bajo `~/domains/EL-DOMINIO-TEMPORAL/`.
3. Copia `vbs-app/.env.example` a `vbs-app/.env`, ajusta `APP_URL` a la URL HTTPS del sitio, genera una `APP_KEY` propia y comprueba que la portada cargue. Las fotos originales quedan en `vbs-app/storage/app/public/mvp/`. El repositorio contiene las imágenes conceptuales de `public/images/`.

## Conectar GitHub con Hostinger

1. En **hPanel → sitio temporal → Acceso SSH**, habilita SSH y copia el host, puerto, usuario y la huella de la clave de servidor **ED25519** con formato `SHA256:…`. Hostinger ofrece SSH en Web Premium y planes superiores.
2. Genera una clave SSH Ed25519 dedicada para la automatización. Déjala sin frase de paso para permitir el acceso no interactivo de Actions. Registra el archivo público `.pub` en **hPanel → Acceso SSH → Agregar clave SSH**. Guarda la clave privada exclusivamente como secreto de GitHub.
3. En **GitHub → Settings → Secrets and variables → Actions**, crea las siguientes variables de repositorio. Configura `HOSTINGER_SITE_URL` al final para habilitar la publicación.

| Variable | Valor |
| --- | --- |
| `HOSTINGER_SSH_HOST` | Host o IP de la conexión SSH en hPanel |
| `HOSTINGER_SSH_PORT` | Puerto que indica hPanel |
| `HOSTINGER_SSH_USER` | Usuario SSH del alojamiento |
| `HOSTINGER_SSH_FINGERPRINT` | Huella ED25519 del servidor que muestra hPanel |
| `HOSTINGER_SITE_URL` | URL HTTPS exacta del sitio temporal, sin ruta |

Crea el secreto de repositorio `HOSTINGER_SSH_PRIVATE_KEY` con el contenido del archivo privado de la clave dedicada. Desde **Actions → Desplegar VBS en Hostinger → Run workflow**, selecciona `main` y ejecuta el primer despliegue. Consulta el paso **Publicar en Hostinger** para ver la URL y la versión comprobada.

Si aparece `error in libcrypto`, revisa el secreto de GitHub. Usa el archivo privado OpenSSH que empieza con `-----BEGIN OPENSSH PRIVATE KEY-----` y termina con `-----END OPENSSH PRIVATE KEY-----`, con sus líneas originales. En hPanel registra el archivo público terminado en `.pub` del mismo par de claves.

## Archivos que conserva el despliegue

- Laravel sigue leyendo el `.env` y el almacenamiento de `vbs-app/`. Las sesiones, las fotos originales, la clave de Laravel y los datos SMTP se conservan al actualizar.
- El código de cada publicación queda en `.vbs-deploy/releases/`, junto a `public_html/`. Los recursos compilados quedan en `public_html/build/`. Cada versión usa su propio manifiesto de Vite. Los archivos con hash de publicaciones anteriores permanecen disponibles para navegadores con páginas abiertas.
- Se conserva la versión anterior hasta verificar la nueva. Si falla la comprobación HTTPS, se restaura el código anterior. Usa nombres nuevos si reemplazas imágenes estáticas y quieres que el cambio pueda revertirse con el código.
- El flujo parte del MVP actual y puede desplegarse sin base de datos. Cuando se active el futuro panel, su configuración y las migraciones deberán prepararse en el servidor.

Referencias: [Acceso SSH de Hostinger](https://www.hostinger.com/support/1583645-how-to-enable-ssh-access-in-hostinger/), [claves SSH de Hostinger](https://www.hostinger.com/support/5634532-how-to-generate-ssh-keys-and-add-them-to-hostinger-dashboard/) y [despliegues con GitHub Actions](https://docs.github.com/en/actions/how-tos/deploy/configure-and-manage-deployments/control-deployments).
