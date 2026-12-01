# 02 · Especificación de requerimientos
**Versión:** 0.1.0 · Borrador

Prioridad A: alta; M: media. B: base pública; P: panel base; O: opcional; T: técnico. Los opcionales solo se implementan tras aprobación comercial.

| ID | Alcance | Prioridad | Requerimiento verificable | HU / CU |
|---|---|---|---|---|
| RF-01 | B | A | Mostrar inicio y navegación a secciones | HU-01 / CU-01 |
| RF-02 | B | A | Mostrar carrusel con controles manuales | HU-01 / CU-01 |
| RF-03 | B | A | Mostrar información corporativa | HU-01 / CU-01 |
| RF-04 | B | A | Mostrar servicios y acceso a cotización | HU-01 / CU-01 |
| RF-05 | B | A | Listar proyectos publicados | HU-02 / CU-02 |
| RF-06 | B | M | Filtrar proyectos por categoría | HU-02 / CU-02 |
| RF-07 | B | A | Mostrar detalle de proyecto publicado | HU-02 / CU-02 |
| RF-08 | B | A | Visualizar galería de proyecto | HU-02 / CU-02 |
| RF-09 | B | A | Comparar imágenes antes/después | HU-03 / CU-02 |
| RF-10 | B | A | Validar y enviar solicitud de cotización | HU-04 / CU-03 |
| RF-11 | B | A | Abrir WhatsApp con número configurado | HU-04 / CU-03 |
| RF-12 | B* | M | Mostrar testimonios publicados | HU-01 / CU-01 |
| RF-13 | P | A | Iniciar y cerrar sesión | HU-05 / CU-04 |
| RF-14 | P | M | Recuperar contraseña mediante correo | HU-05 / CU-04 |
| RF-15 | P | A | Mostrar solo módulos autorizados | HU-05 / CU-04 |
| RF-16 | O | A | Crear, editar, ordenar y eliminar diapositivas | HU-06 / CU-05 |
| RF-17 | O | A | Crear, editar, publicar y retirar proyectos | HU-07 / CU-06 |
| RF-18 | O | A | Cargar, ordenar, reemplazar y eliminar fotos de galerías | HU-07 / CU-06 |
| RF-19 | O | A | Gestionar pares antes/después | HU-08 / CU-07 |
| RF-20 | O | A | Gestionar servicios | HU-09 / CU-08 |
| RF-21 | O | M | Gestionar testimonios | HU-10 / CU-08 |
| RF-22 | O | A | Actualizar contacto y redes | HU-11 / CU-08 |
| RF-23 | T | A | Habilitar módulos contratados mediante configuración técnica | HU-12 / CU-09 |
| RF-24 | T | A | Validar, optimizar, reemplazar y limpiar archivos multimedia | HU-13 / CU-10 |
| RF-25 | B | M | Configurar metadatos, sitemap, Analytics y Search Console | HU-14 / CU-01 |

*RF-12 pendiente de confirmación. RF-14 y borradores pendientes de aprobación de alcance.

## Requerimientos no funcionales
| ID | Criterio propuesto | Verificación |
|---|---|---|
| RNF-01 | LCP objetivo ≤ 2,5 s en condiciones representativas | Lighthouse móvil; registrar entorno y resultados |
| RNF-02 | HTTPS, CSRF, validación servidor y secretos fuera del repositorio | Pruebas de configuración y solicitudes inválidas |
| RNF-03 | Autorización por rol y módulo en servidor | Acceso directo no autorizado denegado |
| RNF-04 | Diseño adaptable desde 360 px | Pruebas móvil, tablet y escritorio |
| RNF-05 | Chrome, Edge, Firefox y Safari modernos | Pruebas de navegación |
| RNF-06 | Separación de lógica, vistas y persistencia | Revisión de código |
| RNF-07 | URLs legibles, títulos, descripción y sitemap | Inspección de HTML y sitemap |
| RNF-08 | Imágenes optimizadas, límites y MIME validado | Pruebas de subida y reemplazo |
| RNF-09 | Respaldo de BD y archivos; restauración comprobada | Prueba de restauración; frecuencia por confirmar |
| RNF-10 | Teclado, foco visible, alt y movimiento reducido | Pruebas manuales de accesibilidad |
| RNF-11 | Minimización de datos de contacto y protección antispam | Validación, rate limiting y revisión de privacidad |
