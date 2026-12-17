# Fundación SAN – Sitio web institucional

Sitio web de la **Fundación Serranía Alto del Nudo (Fundación SAN)**, una organización ambiental sin ánimo de lucro de Dosquebradas, Risaralda (Colombia).

🌐 **En producción:** [fundacionsan.com](https://fundacionsan.com)

## Qué hice

- Diseñé y desarrollé el sitio desde cero a partir de un diseño en **Figma** (7 páginas).
- Lo construí en **PHP puro, sin frameworks**, con plantillas reutilizables y contenidos centralizados en `includes/`, para que actualizarlo sea sencillo.
- Construí **4 formularios** (contacto, experiencias, talleres y festival) con validación del lado del servidor, protección **CSRF**, envío por correo y registro de respaldo.
- Implementé **SEO técnico**: metadatos Open Graph, datos estructurados **JSON-LD**, `sitemap.xml` y `robots.txt` dinámicos, `llms.txt` y URLs limpias con `.htaccess`.
- Agregué galería con filtros y "Cargar más", visor de fotos y menú móvil en **JavaScript** sin librerías.
- Gestioné el despliegue en **Hostinger**.

## Tecnologías

PHP 8 · HTML5 · CSS3 · JavaScript · Apache (.htaccess) · Figma · Hostinger

## Estructura

| Ruta | Contenido |
|---|---|
| `index.php`, `quienes-somos.php`, `experiencias.php`, `talleres.php`, `festival-de-aves.php`, `galeria.php`, `contacto.php` | Páginas del sitio |
| `includes/config.php` | Datos de contacto, menú y utilidades |
| `includes/data.php` | Contenido (tarjetas, experiencias, talleres, galería) |
| `includes/formulario.php` | Campos, validación y envío de los formularios |
| `includes/componentes.php`, `header.php`, `footer.php` | Bloques reutilizables |
| `assets/css/main.css`, `assets/js/main.js` | Estilos e interacción |
| `robots.php`, `sitemap.php`, `llms.php` | Archivos para buscadores y asistentes de IA |

## Verlo en local

```bash
php -S localhost:8000 router.php
```

Luego abre <http://localhost:8000>.

---

Desarrollado por **Felipe Galindo** · [LinkedIn](https://www.linkedin.com/in/pipe-galindo)
