# 04 · Casos de uso
**Versión:** 0.1.0 · Borrador

## Vista general
```mermaid
flowchart LR
 V[Visitante] --> C1[CU-01 Consultar empresa]
 V --> C2[CU-02 Explorar proyectos]
 V --> C3[CU-03 Contactar]
 A[Administrador VBS] --> C4[CU-04 Acceder al panel]
 A --> C5[CU-05 Gestionar carrusel]
 A --> C6[CU-06 Gestionar proyectos y galerías]
 A --> C7[CU-07 Gestionar comparativas]
 A --> C8[CU-08 Gestionar otros contenidos]
 T[Administrador técnico] --> C9[CU-09 Habilitar módulos]
 C5 --> C10[CU-10 Gestionar archivos]
 C6 --> C10
 C7 --> C10
 C8 --> C10
```
Diagrama de relaciones funcionales, no notación UML formal.

| ID | Actor / precondición | Flujo principal | Alternativas y excepciones | Postcondición |
|---|---|---|---|---|
| CU-01 | Visitante / sitio disponible | Abrir inicio; navegar a empresa o servicios; consultar contenido | Sin contenido: ocultar bloque vacío | Información visible |
| CU-02 | Visitante / sitio disponible | Abrir portafolio; filtrar; seleccionar proyecto; consultar galería y comparativa | Sin resultados: mensaje; proyecto no publicado: 404 | Proyecto consultado |
| CU-03 | Visitante / contacto configurado | Abrir formulario; introducir datos; validar; enviar; confirmar | Datos inválidos: errores; fallo de correo: informar; WhatsApp: abrir enlace | Solicitud entregada al canal configurado o error informado |
| CU-04 | Administrador / cuenta activa | Introducir credenciales; validar; iniciar sesión; mostrar módulos | Credenciales inválidas: error genérico; recuperación por correo si habilitada; cerrar sesión | Sesión iniciada o terminada |
| CU-05 | Admin / carrusel habilitado | Listar diapositivas; crear o editar; ordenar; guardar | Archivo inválido: rechazar; eliminar: confirmar | Carrusel actualizado |
| CU-06 | Admin / proyectos habilitado | Crear proyecto; asignar categoría; cargar portada y galería; publicar | Borrador si aprobado; datos inválidos: corregir; eliminar: confirmar | Portafolio actualizado |
| CU-07 | Admin / comparativas habilitado | Seleccionar proyecto existente; cargar antes y después; guardar | Par incompleto: rechazar publicación | Comparativa disponible |
| CU-08 | Admin / módulo correspondiente habilitado | Seleccionar servicios, testimonios o contacto; editar datos; validar; guardar | Módulo no contratado: denegar; URL inválida: corregir | Contenido actualizado |
| CU-09 | Técnico / autorización técnica | Confirmar contratación; actualizar configuración; comprobar permisos y navegación | Configuración inválida: revertir; deshabilitar sin borrar contenido | Módulos autorizados disponibles |
| CU-10 | Admin autorizado o técnico / operación multimedia | Validar; optimizar; guardar nuevo; confirmar BD; limpiar archivo anterior sin referencias | Fallo de guardado: conservar anterior; fallo de BD: limpiar nuevo; fallo de limpieza: registrar | Rutas consistentes y limpieza realizada o pendiente de reintento |

En CU-05 a CU-08 se exige sesión válida y autorización del módulo para todas las operaciones, incluidas las peticiones directas.
