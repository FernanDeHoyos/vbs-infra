# 03 · Reglas de negocio
**Versión:** 0.1.0 · Borrador

| ID | Regla |
|---|---|
| RN-01 | El panel requiere autenticación y autorización. No habrá registro público de administradores. |
| RN-02 | Solo se administran módulos contratados; ocultar menú no sustituye autorización en servidor. |
| RN-03 | El panel base se contrata una vez; los módulos se pueden añadir posteriormente. |
| RN-04 | Solo contenido publicado/activo aparece en el sitio público. |
| RN-05 | Un proyecto puede tener múltiples fotografías ordenadas y una portada. |
| RN-06 | Una comparativa publicada requiere ambas imágenes. |
| RN-07 | Subidas JPG, PNG o WebP; máximo propuesto 10 MB, ancho máximo 1920 px tras optimizar, sin ampliar originales pequeños. Validar MIME real y dimensiones; rechazar archivos inválidos. |
| RN-08 | Deshabilitar administración no elimina ni oculta contenido público existente. |
| RN-09 | El cliente no modifica plantillas, CSS, estructura ni configuración técnica. |
| RN-10 | Dominio renovado anualmente; hosting de cortesía hasta 2029 (fecha exacta pendiente). |
| RN-11 | Cada archivo nuevo recibe nombre UUID; guardar ruta relativa y metadatos, no binario en BD. |
| RN-12 | Reemplazar: guardar nuevo archivo, confirmar cambio en BD y solo después eliminar anterior si no tiene referencias. Si falla BD, conservar anterior y limpiar nuevo archivo. |
| RN-13 | Al eliminar contenido, confirmar operación y eliminar archivos sin referencias tras confirmar BD. Si falla limpieza, registrar y permitir reintento. |
| RN-14 | No eliminar archivos de contenido compartido ni archivos fuera del disco autorizado. |
| RN-15 | La cotización no implica contratación; no mostrar éxito si falla envío. |
| RN-16 | Si comparativas se contrata sin proyectos, se propone seleccionar proyectos existentes sin habilitar CRUD de proyectos; validar con cliente. |
| RN-17 | Los contenidos no administrables se cargan mediante configuración técnica o datos iniciales. |

Los límites de archivos y dependencias son propuestas técnicas; validar capacidad real del hosting y volumen de contenido.
