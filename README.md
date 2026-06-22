# Servicios APROS - WordPress Theme

Tema personalizado desarrollado para la prueba técnica de APROS. Implementa una landing page responsive con integración nativa de WordPress y funcionalidades de filtrado/ordenamiento en JavaScript vanilla.

## Requisitos del Sistema

- **WordPress**: 6.0 o superior
- **PHP**: 7.4 o superior

## Estructura del Tema

El tema cumple estrictamente con los estándares de desarrollo de WordPress:

```text
tema-apros-servicios/
├── style.css                 # Declaración de metadatos del tema
├── functions.php             # Registro y encolado de assets (wp_enqueue_scripts)
├── index.php                 # Fallback de seguridad (redirige al inicio)
├── page-servicios-apros.php  # Plantilla de página principal
└── assets/
    ├── css/
    │   └── servicios-apros.css
    └── js/
        └── servicios-apros.js
```

## Instrucciones de Instalación

1. Copie la carpeta `tema-apros-servicios` al directorio `wp-content/themes/` de su instalación de WordPress.
2. Ingrese al panel de administración de WordPress (`/wp-admin`).
3. Navegue a **Apariencia > Temas**.
4. Localice el tema **"Apros Servicios"** y haga clic en **Activar**.

## Configuración de la Landing Page

Para que la landing page se muestre correctamente:

1. Navegue a **Páginas > Añadir nueva**.
2. Ingrese el título `Servicios APROS`.
3. En el panel lateral derecho, expanda la sección **Atributos de página** (o **Plantilla** dependiendo de la versión de WP).
4. En el menú desplegable de plantillas, seleccione **"Servicios APROS Landing"**.
5. Haga clic en **Publicar**.

## Notas Técnicas

- **Encolado de Assets**: Los estilos CSS y scripts JS están registrados correctamente utilizando `wp_enqueue_style` y `wp_enqueue_script` en el archivo `functions.php`. No existen llamadas estáticas en el HTML.
- **JavaScript**: Lógica construida en Vanilla JS sin dependencias externas (jQuery no es requerido). Implementa renderizado dinámico del DOM para las tarjetas de servicios.
- **CSS**: Arquitectura basada en CSS puro (variables, Grid, Flexbox) orientado al rendimiento y responsividad total.
- **Semántica**: El HTML utiliza etiquetas semánticas (`<header>`, `<section>`, `<article>`) y atributos ARIA básicos para accesibilidad.

## Decisiones Tomadas

1. **Arquitectura del Tema:** Se optó por construir un tema de WordPress desde cero (Custom Theme) en lugar de depender de page builders. Esto garantiza un control absoluto sobre el HTML/CSS y demuestra capacidad técnica para desarrollo nativo en WordPress.
2. **Vanilla JavaScript:** Se implementaron las funcionalidades de filtrado y ordenamiento puramente con Vanilla JS para mantener el proyecto ligero, demostrando un dominio sólido de las bases de programación (manipulación del DOM, métodos de arrays y eventos).
3. **Independencia del Entorno:** El entregable se estructuró como un tema instalable (`tema-apros-servicios`) independiente de LocalWP. Esto asegura que el evaluador pueda probar el código instantáneamente en cualquier servidor estándar sin lidiar con problemas de configuración de bases de datos.
4. **Diseño Limpio:** Se simplificó la interfaz para adherirse estrictamente a los requerimientos de la prueba, asegurando que la landing sea directa, responsive y cumpla con todos los puntos solicitados sin elementos distractores.

## Mejoras Futuras

- **Custom Post Types (CPT):** Migrar el array estático de `servicios-apros.js` hacia un tipo de entrada personalizado en WordPress. Esto permitiría al usuario administrador gestionar los servicios (agregar, editar, eliminar) directamente desde el panel de WordPress.
- **Carga Dinámica con API REST:** Consumir los datos desde la API REST nativa de WordPress mediante `fetch()`, permitiendo que el filtrado y ordenamiento interactúen con la base de datos real del sitio.
- **Animaciones Avanzadas:** Incorporar bibliotecas ligeras o intersection observers más complejos para enriquecer la experiencia de usuario durante el scroll.

---

*(El archivo `index.html` provisto en la raíz del repositorio es puramente referencial para visualizar la maqueta estética sin necesidad de levantar el entorno PHP/WordPress).*
