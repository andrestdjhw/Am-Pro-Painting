# AM PRO Painting — tema de WordPress

Lee BRIEF.md. El copy en inglés es final: úsalo **literal**, sin reescribirlo, resumirlo ni agregar frases. No inventes reseñas, calificaciones, número de reseñas, años de experiencia, número de proyectos, clientes, marcas, certificaciones, garantías, tiempos de entrega ni precios. Los únicos números permitidos están en la sección 12. Cuando encuentres `[PENDIENTE]` o `[CONFIRMAR]`, deja un comentario `<!-- TODO: ... -->` en la plantilla y no muestres ese texto.

## Arquitectura
- React (compilado con `@wordpress/scripts`, entrada `src/index.js`) **solo** para: Navbar, Footer, ContactForm y Chatbot (más el iniciador de cotización del hero si se usa el Home v3).
- Todo lo demás son plantillas PHP (`template-*.php`, `page-*.php`) con Tailwind v4 (`src/index.css` → `build/index.css`).
- Colores solo con tokens semánticos del `@theme` (`bg-brand`, `text-action`, `bg-surface`…). Nunca un hex directo en plantillas ni clases tipo `bg-[#...]`. La paleta es provisional; cambiarla = editar solo el bloque `@theme`.
- Animaciones: `assets/css/motion.css` + `assets/js/motion.js` (encolados en `functions.php`). Dependen de nombres de clase/ID concretos (lista en BRIEF 8b); si cambias un selector, la animación deja de funcionar sin error.
- `_reference/` tiene los mockups HTML del Home (v1, v2, v3): son la referencia visual. No es código de producción.
- El brief es el piso, no el techo: lo visual se puede mejorar; el copy y los datos no se cambian sin preguntar.

## Comandos
- `npm start` — watch de JS + Tailwind
- `npm run build` — build de producción
