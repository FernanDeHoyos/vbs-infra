# 05 · Historias de usuario y backlog inicial
**Versión:** 0.1.0 · Borrador

| ID | Historia | Criterios de aceptación | Dependencia |
|---|---|---|---|
| HU-01 | Como visitante quiero conocer la empresa y sus servicios para evaluar su oferta. | Inicio navegable; carrusel con controles; servicios con descripción; CTA visible; sin bloques vacíos. | Contenido corporativo |
| HU-02 | Como visitante quiero explorar proyectos para conocer la experiencia de VBS. | Solo publicados; filtro funcional; detalle y galería; 404 para no publicados. | Datos de proyectos |
| HU-03 | Como visitante quiero comparar antes y después para apreciar resultados. | Ambas imágenes visibles; control táctil y teclado; alternativa estática si no hay JS. | HU-02 |
| HU-04 | Como visitante quiero solicitar cotización para contactar a VBS. | Campos requeridos validados; correo enviado antes de confirmar éxito; error recuperable; WhatsApp correcto; aviso de privacidad. | Correo y contacto |
| HU-05 | Como administrador quiero acceder a un panel seguro para gestionar contenido. | Login y logout; credenciales inválidas rechazadas; rutas protegidas; menú según módulos; recuperación si aprobada. | Panel base contratado |
| HU-06 | Como administrador quiero actualizar el carrusel para mantener vigente el inicio. | CRUD, orden y estado; cambios reflejados; archivo anterior limpiado según RN-12. | HU-05, HU-12, HU-13 |
| HU-07 | Como administrador quiero gestionar proyectos y galerías para actualizar el portafolio. | Título, categoría, descripción, portada; múltiples fotos ordenables; publicación y retirada; borrador si aprobado. | HU-05, HU-12, HU-13 |
| HU-08 | Como administrador quiero gestionar comparativas para mostrar transformaciones. | Selección de proyecto; par completo; reemplazo individual seguro; permisos independientes. | HU-05, HU-12, HU-13; proyectos existentes |
| HU-09 | Como administrador quiero actualizar servicios para reflejar la oferta. | Crear, editar, retirar y ordenar; campos válidos; cambios públicos. | HU-05, HU-12, HU-13 |
| HU-10 | Como administrador quiero publicar testimonios para generar confianza. | Crear, editar y retirar; autorización de publicación del testimonio confirmada por VBS. | HU-05, HU-12 |
| HU-11 | Como administrador quiero actualizar contacto para mantener canales vigentes. | Validación de correo, teléfono y URLs; enlaces públicos actualizados. | HU-05, HU-12 |
| HU-12 | Como técnico quiero habilitar módulos contratados para respetar el alcance. | Menú y rutas protegidos; cambios de configuración verificables; deshabilitar no borra datos. | Panel base |
| HU-13 | Como administrador quiero reemplazar imágenes sin acumular archivos. | MIME y tamaño válidos; WebP; UUID; ruta actualizada; limpieza posterior a confirmación; fallos no rompen contenido. | Almacenamiento local |
| HU-14 | Como responsable de VBS quiero facilitar indexación y medición para conocer el alcance del sitio. | Metadatos y sitemap; Analytics y Search Console configurados si se proporcionan accesos y consentimiento aplicable. | Dominio y accesos |

## Escenarios críticos de aceptación (Dado/Cuando/Entonces)
- HU-06: Dado un usuario sin permiso de carrusel, cuando envía una petición directa de edición, entonces el servidor deniega la operación y no cambia datos.
- HU-13: Dada una imagen vigente, cuando falla la persistencia de la nueva ruta, entonces la anterior sigue disponible y el archivo nuevo se limpia o registra para limpieza.
- HU-13: Dado un archivo todavía referenciado, cuando se reemplaza una de sus referencias, entonces el archivo no se elimina.
- HU-04: Dado un fallo del servicio de correo, cuando se envía una cotización, entonces no se presenta confirmación de éxito.
- HU-12: Dado un módulo deshabilitado, cuando se consulta su contenido público publicado, entonces sigue disponible.

## Orden de implementación propuesto
1. Validación de alcance, infraestructura, modelo de datos y wireframes.
2. Base Laravel, layout, navegación, contenido público (HU-01 a HU-03).
3. Contacto, SEO y medición (HU-04, HU-14).
4. Si se contrata panel: identidad, permisos y almacenamiento (HU-05, HU-12, HU-13).
5. Implementar únicamente módulos contratados (HU-06 a HU-11).
6. Pruebas, despliegue y entrega.

## Definition of Done
Criterios cumplidos, pruebas relevantes aprobadas, diseño responsive revisado, autorización comprobada cuando aplica, código versionado, documentación actualizada y sin defectos críticos conocidos. Estimaciones y sprints se definirán tras confirmar módulos y wireframes.
