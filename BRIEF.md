# BRIEF — Sitio nuevo de AM PRO Painting · Perris, CA (Riverside County)

**Cliente:** AM PRO Painting (Antonio Martínez y Brenda) · pintura residencial y comercial, interior y exterior, más pisos epóxicos
**Oficina:** 916 Regency St., Perris, CA 92571 · Principal (951) 564-9466 · Oficina (951) 564-9467
**Sitio actual:** https://www.ampropaintinginc.com/ (hecho en **Wix**; se migra a WordPress con el tema propio de 828; el dominio se conserva)
**Para:** Daniel (Dani) y Ricardo, para usar con Claude Code dentro de la carpeta del tema
**Preparado por:** 828 Marketing Solutions · 17 dic 2026 · v1.2 (3 estructuras de Home; paleta provisional con 6 opciones; el branding nuevo manda)
**Fuentes:** "AM PRO Painting — Industry Intelligence & Strategic Growth Report" de Manuel (828, 16 dic 2026, 34 láminas), Cuestionario de Desarrollo Web AM PRO (dic 2026), Cuestionario de Branding 2026 (respondido por Antonio y Brenda), sitio actual (revisado el 17 dic 2026: Home, Services, About, Commercial, Epoxy), y el 828 Brain (IBISWorld 238320, motivaciones, miedos y señales de confianza).

> Idiomas: lo que es para el equipo está en español. **Todo el texto del sitio está en inglés y es el texto final** (salvo la página `/es/`, que va en español). Lo que está entre `[PENDIENTE: …]` o `[CONFIRMAR: …]` no se publica hasta que se llene.

---

## 0. Cómo usar este archivo con Claude Code

> ### ⚠️ Dani: este brief es el piso, no el techo
> **Indicación directa de Eunice:** los mockups y las animaciones de este paquete son la base mínima. **Tú tienes que pulir el sitio** con animaciones, distribuciones y detalles propios. **No te quedes solo con lo que se te da.** Busca referencias (competidores de la sección 2, sitios premiados de contratistas, Awwwards, Godly, Land-book), propón mejoras en layouts, transiciones, microinteracciones, hovers, cargas y versión móvil, y enséñale a Eunice lo que agregues antes de lanzar. Lo único que no se cambia sin preguntar es el **copy** (es final) y los **datos** (sección 12). Todo lo visual se puede mejorar.


1. Guarda este archivo como `BRIEF.md` en la raíz de la carpeta del tema (junto a `functions.php`).
2. En el `CLAUDE.md` del tema (o en el primer mensaje) pon:
   > "Lee BRIEF.md. El copy en inglés es final: úsalo **literal**, sin reescribirlo, resumirlo ni agregar frases. No inventes reseñas, calificaciones, número de reseñas, años de experiencia, número de proyectos, clientes, marcas, certificaciones, garantías, tiempos de entrega ni precios. Los únicos números permitidos están en la sección 12. Cuando encuentres `[PENDIENTE]` o `[CONFIRMAR]`, deja un comentario `<!-- TODO: ... -->` en la plantilla y no muestres ese texto."
3. **Los mockups HTML son la referencia visual exacta, animaciones incluidas (sección 8b).** Copia el mockup aprobado (`mockup-home-v1.html`, `mockup-home-v2.html` o `mockup-home-v3.html`), la carpeta `assets/` y la carpeta `motion/` a `/_reference/` dentro del tema, y pídele a Claude Code: "Usa `_reference/mockup-home-v1.html` como referencia visual del Home: mismas secciones, orden, tamaños, colores, bordes y estilo de botones, traducido a plantillas PHP + Tailwind v4 (con el `@theme` de la sección 8) y componentes React para Navbar, Footer, ContactForm (formulario con selector de tipo de proyecto) y Chatbot. El copy sale de BRIEF.md." Abre el HTML en el navegador junto al sitio y compara sección por sección. `_reference/` no se sube a producción.
4. Construye en este orden: componentes globales → Home → Free Estimate (formulario) → Residential (hub + 3) → Commercial (hub + 3) → Epoxy Floors (hub + 4) → Repairs & Prep → Color Consultation → Projects (tipo de post) → About → Service Areas (hub + 5 ciudades) → FAQ → Contact → `/es/` → blog → legales → redirecciones (sección 3).
5. **Idea del sitio en una línea:** el reporte dice que AM PRO tiene que vender **dos cosas distintas a dos compradores distintos** (dueño de casa y property manager) y que la competencia ya promete "poca molestia"; AM PRO gana con **pruebas concretas del proceso**: qué se protege, qué se repara, qué se termina y quién firma al final. Por eso el sitio tiene **dos caminos claros desde el hero** y un "scope sheet" (hoja de alcance) como elemento visual que se repite.
6. **Dirección visual:** el cliente **cambia de colores y de logo con el branding nuevo de 828**, así que la paleta del sitio es **provisional**: hay 5 propuestas en la sección 8 (`paletas-propuestas.jpg` y el selector A–E en los HTML) y el tema se arma con tokens semánticos para cambiarla en un solo lugar. Lo que sí es fijo: mucho blanco, tipografía grande, el concepto de "hoja de alcance" y nada de pinceles, rodillos ni brochazos (el cliente pidió "que no se vean herramientas alusivas al rubro"). Se ve como empresa grande, respaldada solo con datos reales.

---

## 1. PENDIENTES (llenar antes de publicar)

### Bloquean el lanzamiento
- [ ] **[PENDIENTE: logo y paleta del branding nuevo]** El logo actual es un grafiti verde y negro con salpicadura, sobre fondo naranja, y **se va a cambiar** junto con los colores en el branding nuevo de 828. Mientras llega, Dani elige una de las 5 paletas provisionales de la sección 8. **Cuando 828 entregue el logo nuevo, se usa ese** (SVG horizontal, versión en blanco para fondos oscuros, ícono cuadrado para favicon). Mientras, los mockups usan un wordmark de texto "AM PRO / PAINTING" como placeholder. No usar el grafiti actual en el sitio nuevo sin que Eunice lo apruebe.
- [ ] **[PENDIENTE: nombre legal]** Tres versiones: "AM PRO PAINTING INC." (footer del sitio actual), "AM PRO PAINTING CORP S" (branding, "nombre registrado legalmente") y "AM PRO PAINTING" (CSLB, licencia 1073940). Confirmar el nombre exacto para footer, Terms, Privacy y schema. Nombre visible en el sitio: **AM PRO Painting** (sin puntos; el sitio actual usa "A.M. Pro Painting" en algunos lugares). `[CONFIRMAR]`
- [ ] **[PENDIENTE: correo del sitio]** Hoy usan `ampropaintinginc@gmail.com`. Para que el segmento comercial los tome en serio, crear `estimates@ampropaintinginc.com` (o `info@`) en el dominio y que ahí lleguen los formularios. Mientras no exista, el formulario va al Gmail. `[CONFIRMAR cuál recibe los formularios]`
- [ ] **[PENDIENTE: fotos reales]** Lista en la sección 7. Nada de stock ni IA en proyectos. Las 3–5 obras comerciales con permiso para publicar que pide el reporte (lámina 34) son la prueba principal del segmento comercial.
- [ ] **[PENDIENTE: ID de GA4 / GTM]** Los da Carlos (sección 9). Dani solo los pega.
- [ ] **[PENDIENTE: accesos]** Dominio, hosting y correo están marcados "COMPARTIDO" en el cuestionario. El sitio actual vive en Wix: confirmar dónde está registrado el dominio (Wix o externo) para apuntar el DNS al hosting nuevo sin perder el correo.

### El cliente debe confirmar (si algo no es cierto, se borra la frase completa)
- [ ] **Seguro:** el cliente dice que "todos los trabajadores están asegurados". Pedir el COI: General Liability (límite) y Workers' Compensation. El sitio dice "Insured crews" y "Workers' comp on every crew" **solo** con el documento. El reporte lo pone como requisito del paquete comercial (lámina 27).
- [ ] **Garantía de 2 años:** el cuestionario y el sitio actual hablan de "two-year guarantee on painting projects". Pedir los términos por escrito (qué cubre: peeling, blistering, mano de obra; qué no: daño por agua, movimiento estructural, superficies que el cliente pidió no preparar). El reporte (lámina 27): "Website warranty wording needs written terms before use". Si no hay términos, se quita "2-year written warranty" de todo el sitio.
- [ ] **"100% satisfaction guarantee"** y **"one of the most extensive paint warranties in the business"** (sitio actual, Services): **no se usan** en el sitio nuevo. Son promesas sin términos.
- [ ] **Años de experiencia:** el sitio actual dice "over a decade of experience". Es la experiencia de Antonio como pintor (la empresa se fundó en 2020 y tiene licencia desde 2021). Confirmar **cuántos años exactos** lleva Antonio pintando. El copy dice "[CONFIRMAR: X]+ years in the trade" en About; si no hay número, se usa "Founded in 2020 by a painter who spent years working as a subcontractor".
- [ ] **Equipo:** cuántas cuadrillas y cuántos pintores. Va en About y en el paquete comercial solo si el cliente lo da.
- [ ] **Marcas de pintura:** el sitio actual nombra "Sherman Williams" (es Sherwin-Williams), Dunn-Edwards, Behr y Vista Paint. Confirmar que siguen trabajando con las cuatro. Los logos van en la tira de marcas **solo como "Paints we use"**, nunca como "certified" o "partner" salvo que haya un programa real (ej. Sherwin-Williams PRO+). `[CONFIRMAR]`
- [ ] **BBB:** el sitio actual muestra el sello BBB y el perfil existe (bbb.org/us/ca/perris/profile/painting-contractors/am-pro-painting-1066-850079695). Confirmar si son **acreditados**. Si sí: "BBB Accredited Business". Si no, solo link al perfil, sin sello.
- [ ] **EPA Lead-Safe (RRP):** ¿la empresa tiene certificación EPA RRP? El brain y el reporte (lámina 27) la marcan como señal de confianza en casas anteriores a 1978. Si sí, va en la tira de confianza y en la FAQ. Si no, se quita la pregunta de plomo.
- [ ] **Pisos epóxicos:** ¿los hace el equipo de AM PRO o un sub? ¿Qué sistemas/marcas usan? ¿Hacen prueba de humedad del concreto? El sitio actual dice "lifespan of 10+ years" y "back in operation within a couple of days": **no se publican** hasta que el cliente dé el sistema y el fabricante que lo respalda (reporte, láminas 20 y 27). Confirmar también que la licencia cubre el alcance de pisos (CSLB).
- [ ] **Industrial:** el sitio actual ofrece epoxy para fábricas, hangares y hospitales. El reporte dice tratarlo como "excepción calificada". El sitio menciona "warehouses and commercial spaces" y manda al formulario técnico; no lista hangares ni hospitales.
- [ ] **Horario de atención** (para el pie de página, Google y schema).
- [ ] **¿La oficina recibe clientes?** Si no, la dirección se muestra como "Based in Perris, CA" y el schema usa área de servicio (sección 10).
- [ ] **Español:** 10% de los clientes hablan español. ¿Quién atiende en español (Antonio, Brenda)? Si hay alguien, va "Se habla español" en la barra superior y la página `/es/`.
- [ ] **Radio de servicio:** el cuestionario dice "Riverside County". El reporte propone 0–25 millas como zona principal y proyectos comerciales hasta 50–75 millas caso por caso. El sitio publica la lista de ciudades de la sección 4.13; confirmar si aceptan Murrieta y San Bernardino.
- [ ] **Reseñas:** ¿tienen Google Business Profile? (el sitio actual solo liga Yelp). Elegir 3–5 reseñas reales, palabra por palabra, con nombre como aparece. El widget de reseñas va igual (estándar 828); **ningún número de estrellas escrito a mano**.
- [ ] **Proyectos comerciales:** 3–5 trabajos con permiso para publicar: tipo de propiedad, ciudad, alcance, qué se tuvo que coordinar (residentes, inquilinos, horario), fotos antes/durante/después. Sin esto, la página Projects arranca solo con residenciales.
- [ ] **Paquete para property managers:** ¿pueden mandar W-9, COI con "additional insured" y referencias cuando se los pidan? El sitio ofrece "Request our vendor packet"; si no lo pueden armar todavía, se quita ese botón.
- [ ] **Redes:** Facebook `facebook.com/ampropaintinginc`, Instagram `@am_pro_painting`, Yelp `yelp.com/biz/am-pro-painting-perris`. ¿Hay Google Business Profile, Nextdoor, TikTok? En el sitio actual hay un ícono de Pinterest que lleva al Pinterest de Wix: se quita.
- [ ] **Precios / mínimos:** no se publican precios. ¿Hay un mínimo de trabajo? (el reporte sugiere mínimo o cargo de movilización para 25–50 millas). Si sí, va en la FAQ.
- [ ] **Financiamiento:** ¿lo ofrecen? Si no, no se menciona.

### Datos confirmados (fuente entre paréntesis)
- **Licencia CSLB #1073940**, "AM PRO PAINTING", dirección de Perris (reporte, lámina 03; sitio actual).
- **Licensed & Bonded** (sitio actual).
- **Fundada en 2020; licencia desde 2021** (branding, entrevista).
- **Empresa familiar** (cuestionario, sitio actual).
- **Teléfonos:** principal (951) 564-9466 `tel:+19515649466` · oficina (951) 564-9467 `tel:+19515649467`.
- **Dirección:** 916 Regency St., Perris, CA 92571.
- **Estimados gratis y consulta de color gratis** (sitio actual, cuestionario).
- **15 servicios** (cuestionario web, sección 02). Prioridad: pintura interior y exterior. Complementos: epóxicos y preparación.
- **Nombre:** AM = Antonio Martínez, iniciales del dueño (branding).

---

## 2. Estrategia en una página

### La idea central (reporte de Manuel, láminas 02, 20 y 21)
> "Start with recurring property work and protect the residential business."

AM PRO hoy vive de residencial y quiere crecer en comercial. El reporte no dice "salta a obras grandes"; dice: **primero property managers (apartment turns, áreas comunes, repintado por fases de HOAs) en la zona actual, sin descuidar residencial**. Y que el sitio le dé a cada comprador **su página, su prueba y su siguiente paso** (lámina 25).

### Quién compra (reporte láminas 08, 19 y 20; brain)
| Comprador | Qué compra en realidad | Su miedo | Qué le damos |
|---|---|---|---|
| **Dueño de casa** (Riverside County: 69.1% de viviendas ocupadas son de dueño) | Un proyecto predecible: saber qué se protege, qué se repara y qué queda terminado | Desorden, daño, cambios ocultos, que se pase de tiempo o presupuesto, contratista sin seguro | Hoja de alcance por escrito, pasos de preparación, protección, cambio de alcance solo con aprobación escrita, garantía con términos |
| **Property manager / HOA** | Una unidad lista para rentar o una fase terminada que puede comunicar a dueños, residentes o junta | Una queja o un move-in perdido; acabados distintos de unidad a unidad | Inicio, entrega y responsable por fase; punch list; firma de aceptación; paquete de proveedor (W-9, COI) |
| **Negocio / GC** | Un repintado sin parar la operación | Conflictos de alcance, retrasos, callbacks | Alcance con exclusiones, horario fuera de operación, cuadrilla disponible |
| **Pisos epóxicos** | Un piso pensado para el tráfico, el concreto y el tiempo de reapertura | Que se pele o se levante | Formulario técnico: tipo de espacio, tamaño, estado del concreto, uso |

### Qué tiene que lograr el sitio (en orden)
1. Que en 3 segundos cada visitante elija su camino: **casa**, **propiedad/negocio** o **piso epóxico**.
2. Que el dueño de casa pida estimado gratis (llamada o formulario).
3. Que el property manager pida una visita o el paquete de proveedor.
4. Que el lead de epóxico llegue calificado (formulario técnico, reporte lámina 25).
5. Posicionar en Google local para pintura en Perris, Menifee, Moreno Valley, Riverside y Temecula.

### Brechas que aprovechamos (reporte lámina 22)
- Pilot Painting, Painting Unlimited y Acclaimed Painting **ya venden "fases" y "poca molestia"**. AM PRO no gana diciendo lo mismo; gana **mostrando el proceso** (hoja de alcance, fotos de protección y preparación, firma al final) y con casos locales.
- Epoxy I.E. & More e Inland Epoxy venden epóxico técnico. AM PRO separa **garaje decorativo** de **comercial especificado** y no promete durabilidad sin sistema documentado.
- El sitio actual (Wix) mezcla todo, no tiene camino comercial, no tiene reseñas en Google, el correo es Gmail y hay textos con errores ("Sherman Williams"). Partimos de cero en confianza digital.


### Lo que hacen los competidores en sus sitios (revisado el 17 dic 2026)
| Sitio | Qué hace bien | Qué le falta | Qué tomamos / cómo lo superamos |
|---|---|---|---|
| **Pilot Painting & Construction** (comercial, SoCal) | H1 directo por tipo de propiedad; tarjetas por segmento (Apartment, HOA, Condo…); "Schedule a Site Walk"; proceso de 7 pasos; antes/después; FAQ | Cero reseñas en el Home; sin formulario en el Home (todo manda a otra página) | El camino comercial con "Request a Site Walk" y el proceso por fases. AM PRO pone **reseñas arriba** y **el formulario empieza en el hero** (v3) |
| **Hoffman's Painting** (citado por el cliente) | Licencia y años visibles | Sin botón de cotizar en el hero, teléfono solo en el footer, sin reseñas ni proyectos, frases genéricas | Teléfono y CTA en todas las pantallas; pruebas concretas en vez de adjetivos |
| **CR SoCal Paints** (citado por el cliente) | Formulario corto (nombre, teléfono, ZIP, servicio); hace epóxico | El CTA del hero es "Our Services"; licencia solo en el footer; testimonios genéricos; el proceso no explica nada | Formulario corto **dentro del hero** y licencia en la barra superior y en el hero |
| Referencias de diseño (listas "best painter websites 2026": FreshySites, Hook Agency, WebCitz) | Video de fondo en el hero, formulario junto al hero, animación ligada al scroll, antes/después, mapa de cobertura, chat | — | v3 usa hero a todo lo ancho (foto o video), iniciador de cotización en el hero, historia fija al hacer scroll, carretes horizontales y mapa |

### Lo que NO va en el sitio (aunque esté en el reporte)
- Cifras de la industria ($49.1B, márgenes, salarios), economía por cuadrilla, flujo de caja: son para Eunice y el cliente, no para el sitio.
- Ningún "market share", "#1", "best in Riverside" ni "top-rated".
- Trabajo público, prevailing wage, industrial pesado, hangares: fuera del sitio (excepciones calificadas, lámina 18).
- Precios.

### Anillos de servicio (reporte, láminas 15 y 16)
- **0–25 millas de Perris (zona principal, residencial y comercial):** Menifee 7 mi, Moreno Valley 9 mi, Hemet 14 mi, Riverside 14 mi, Murrieta 15 mi, Corona 20 mi, Temecula 21 mi, más Lake Elsinore, San Jacinto, Wildomar y Canyon Lake (cuestionario).
- **25–50 millas:** solo comercial, visitas agrupadas y alcance mínimo (no se anuncian ciudades).
- **50–75 millas:** contratos ancla caso por caso (no se anuncia).

---

## 3. Mapa del sitio

### Menú principal (escritorio)
`Residential ▾` · `Commercial ▾` · `Epoxy Floors ▾` · `Projects` · `About` · `Contact` · [teléfono] · **[Free Estimate]**

- Residential ▾: Interior Painting · Exterior Painting · Cabinet & Stair Rail Painting · Repairs & Surface Prep · Color Consultation
- Commercial ▾: Apartment Turns · HOA & Community Repaints · Commercial Property Repaints · Vendor Packet
- Epoxy Floors ▾: Flake · Quartz · Metallic · Solid Color · Tell Us About Your Floor

### Páginas
| # | Página | URL | Para quién | Conversión |
|---|---|---|---|---|
| 1 | Home | `/` | Todos | Elegir camino → estimado |
| 2 | Residential Painting (hub) | `/residential-painting/` | Dueño de casa | Free Estimate |
| 3 | Interior Painting | `/residential-painting/interior-painting/` | Dueño de casa | Free Estimate |
| 4 | Exterior Painting | `/residential-painting/exterior-painting/` | Dueño de casa | Free Estimate |
| 5 | Cabinet & Stair Rail Painting | `/residential-painting/cabinet-painting/` | Dueño de casa | Free Estimate |
| 6 | Repairs & Surface Prep | `/repairs-and-prep/` | Dueño de casa / PM | Free Estimate |
| 7 | Color Consultation | `/color-consultation/` | Dueño de casa | Book a free consultation |
| 8 | Commercial Painting (hub) | `/commercial-painting/` | PM, HOA, negocio, GC | Request a site walk |
| 9 | Apartment Turns | `/commercial-painting/apartment-turns/` | Property manager | Request a site walk / vendor packet |
| 10 | HOA & Community Repaints | `/commercial-painting/hoa-painting/` | Manager de HOA / junta | Request a site walk |
| 11 | Commercial Property Repaints | `/commercial-painting/property-repaints/` | Retail, oficina, bodega, GC | Request a site walk |
| 12 | Epoxy Floors (hub) | `/epoxy-flooring/` | Garaje / comercial | Formulario técnico |
| 13–16 | Flake / Quartz / Metallic / Solid Color | `/epoxy-flooring/flake/` etc. | Garaje / comercial | Formulario técnico |
| 17 | Projects | `/projects/` + `/projects/{slug}/` | Todos | Estimado |
| 18 | About | `/about/` | Todos | Estimado |
| 19 | Service Areas (hub) | `/service-areas/` | Local | Estimado |
| 20–24 | Perris, Menifee, Moreno Valley, Riverside, Temecula | `/service-areas/perris/` etc. | Local | Estimado |
| 25 | Free Estimate | `/free-estimate/` | Todos | Formulario con selector |
| 26 | Contact | `/contact/` | Todos | Llamada / formulario |
| 27 | FAQ | `/faq/` | Todos | — |
| 28 | Vendor Packet | `/commercial-painting/vendor-packet/` | PM | Formulario corto `[CONFIRMAR que existe el paquete]` |
| 29 | Pintura en español | `/es/` | Clientes hispanohablantes | Llamada `[CONFIRMAR]` |
| 30 | Blog | `/blog/` + 4 artículos | SEO / AEO | Estimado |
| 31 | Thank You | `/thank-you/` (noindex) | — | — |
| 32 | Privacy / Terms / 404 | `/privacy-policy/` `/terms/` | — | — |

**Por qué no hay 10 páginas de ciudad:** en Maury Painting (otro cliente de pintura de 828) las 12 páginas de ciudad tienen el mismo texto con otro nombre y Google las puede tomar como duplicadas. Aquí arrancamos con 5 ciudades, cada una con texto propio; las demás (Hemet, Corona, Murrieta, Lake Elsinore, San Jacinto, Wildomar, Canyon Lake) se listan en `/service-areas/` y reciben página cuando haya un proyecto real ahí que mostrar (reporte lámina 25: "Link city pages to local case evidence").

**Por qué "Repairs & Surface Prep" es una sola página:** drywall, textura, wood rot, carpintería menor, power washing, stucco menor, wallpaper removal y wood staining son complementos (cuestionario). Una página fuerte con una sección H2 por servicio (con ancla, ej. `/repairs-and-prep/#drywall-repair`) posiciona mejor que 7 páginas delgadas. Si uno de ellos empieza a traer leads, se separa.

### Redirecciones 301 (desde Wix; hacerlas el día del cambio de DNS)
| URL vieja | URL nueva |
|---|---|
| `/services` | `/residential-painting/` |
| `/about` | `/about/` |
| `/painting-estimates` | `/free-estimate/` |
| `/commercial-painting` | `/commercial-painting/` |
| `/residential-painting` | `/residential-painting/` |
| `/painting-galleries` | `/projects/` |
| `/epoxy-services` | `/epoxy-flooring/` |
| `/general-1` | `/epoxy-flooring/flake/` |
| `/general-1-1` | `/epoxy-flooring/quartz/` |
| `/general-1-2` | `/epoxy-flooring/solid-color/` |
| `/general-1-3` | `/epoxy-flooring/metallic/` |
| `/color-chart` | `/epoxy-flooring/#colors` |
| `/privacy-policy` | `/privacy-policy/` |
| `/website-disclaimer` | `/terms/` |
| `/dmca` | `/terms/` |

Antes de cambiar el DNS, sacar la lista completa de URLs indexadas con `site:ampropaintinginc.com` y Search Console (si existe) por si hay más.

---

## 4. Páginas y copy

### 4.0 Componentes globales

#### Barra superior (escritorio; fondo `ink`; en móvil se esconde)
Izquierda: `(951) 564-9466` (tel:) · `Office (951) 564-9467` · `estimates@ampropaintinginc.com` `[PENDIENTE: correo del dominio; mientras, ampropaintinginc@gmail.com]` · `916 Regency St., Perris, CA` (link a Google Maps)
Derecha: `CSLB Lic. #1073940` · `Se habla español` `[CONFIRMAR]` · íconos Facebook, Instagram, Yelp (sin Pinterest).

#### Navbar (React, fija, se encoge al bajar 80 px)
Logo (izquierda) · menú de la sección 3 · teléfono `(951) 564-9466` con ícono · botón **Free Estimate** (`bg-action text-on-action`).
Móvil: logo + botón de llamada + hamburguesa. El menú abierto muestra primero los tres caminos (Residential, Commercial, Epoxy Floors) como tarjetas grandes y después el resto.

#### Selector de camino ("Path chips") — componente reutilizable
Cuatro tarjetas tipo muestra de color (chip de pintura vertical: franja de color arriba, texto abajo). Se usa en el Home (debajo del hero) y en Free Estimate.
| Chip | Título | Texto | Link |
|---|---|---|---|
| `brand` | **I own a home** | Interior, exterior, cabinets and repairs. Free in-home estimate and color consultation. | `/residential-painting/` |
| `brand-2` | **I manage a property** | Apartment turns, common areas and phased HOA repaints with a documented handoff. | `/commercial-painting/` |
| `ink` | **I run a business** | Offices, retail and warehouse repaints scheduled around your hours. | `/commercial-painting/property-repaints/` |
| `action` | **I need an epoxy floor** | Flake, quartz, metallic and solid color systems for garages and commercial spaces. | `/epoxy-flooring/` |

#### Tira de confianza (debajo del selector; fondo blanco; íconos de línea, sin herramientas)
`CSLB Lic. #1073940` · `Licensed & Bonded` · `Insured crews` `[CONFIRMAR COI]` · `2-year written warranty on painting` `[CONFIRMAR términos]` · `Free estimates & color consultations` · `Family-owned since 2020`

#### Widget de reseñas (estándar 828: en el Home justo después de la tira de confianza)
Trustindex con reseñas de Google (y Yelp si se puede). Título: **"What homeowners and property managers say."** Botón: **"Leave a review"** (link directo a la reseña de Google, `[PENDIENTE: link del perfil]`). Sin número de estrellas escrito a mano.

#### Tira de marcas (Home, Residential, About)
Título pequeño: **"Paints we use"** · Sherwin-Williams · Dunn-Edwards · Behr · Vista Paint `[CONFIRMAR]` · después, separado por una línea: BBB `[CONFIRMAR acreditación]` · CSLB.

#### Banda de CTA final (todas las páginas, antes del footer; fondo `brand`)
- H2: **Get the scope in writing before you decide.**
- Texto: Tell us what you need painted. We walk the space, answer your questions and send a written estimate that lists prep, protection, products and finish. No cost, no pressure.
- Botones: **Get a Free Estimate** · **Call (951) 564-9466**
- En páginas comerciales el H2 cambia a: **Plan your next turn or repaint with us.** y el botón a **Request a Site Walk**.

#### Footer (fondo ink)
- Columna 1: logo en blanco · "Family-owned painting contractor in Perris, CA, serving homes, properties and businesses across Riverside County." · CSLB Lic. #1073940 · Licensed & Bonded
- Columna 2 **Residential:** Interior Painting, Exterior Painting, Cabinet & Stair Rail Painting, Repairs & Surface Prep, Color Consultation
- Columna 3 **Commercial:** Apartment Turns, HOA & Community Repaints, Commercial Property Repaints, Vendor Packet
- Columna 4 **Epoxy Floors:** Flake, Quartz, Metallic, Solid Color
- Columna 5 **Contact:** 916 Regency St., Perris, CA 92571 · Main (951) 564-9466 · Office (951) 564-9467 · correo · Hours `[PENDIENTE]` · redes
- Línea de abajo: © {año} {nombre legal `[CONFIRMAR]`} · Privacy Policy · Terms · Cookie Settings · Service Areas · **Crafted by 828 Marketing Solutions** (link a 828)

#### Barra fija en móvil (estándar 828)
Dos botones: **Call** (tel:+19515649466) · **Free Estimate** (`/free-estimate/`). Se oculta cuando el formulario está en pantalla.

#### Chatbot (React; esquina inferior derecha; guion en 5.1)

---

### 4.1 Home — `/`

**Tres estructuras de Home para escoger (mismo copy, distinto orden y forma):**
- **v1 "Scope sheet":** hero dividido (texto + foto con la hoja de alcance encima), 4 chips de camino, tira de confianza, reseñas, dos columnas casa/propiedad, proceso horizontal, epóxico, proyectos con antes/después, marcas, área, FAQ, CTA con formulario.
- **v2 "Two doors":** titular centrado y el hero partido en dos puertas (casas / propiedades), franja de epóxico, cifras de confianza, reseñas, hoja de alcance con pestañas, proceso vertical, epóxico en franja, mosaico de proyectos, marcas + ciudades, FAQ en 2 columnas, CTA oscuro.
- **v3 "Project file"** (la más ambiciosa; recomendada si se busca "wow"): barra de anuncio + navbar transparente sobre un **hero a todo lo ancho (foto o video)** con el H1 grande abajo a la izquierda y un **iniciador de cotización de 3 pasos dentro del hero** ("What are we painting?" con 4 opciones + ciudad/ZIP + Continue); **marquee de ciudades** con distancias; **carrete horizontal de reseñas** con flechas y arrastre; **historia fija al hacer scroll** (la foto de la izquierda se queda fija y cambia con cada uno de los 5 pasos, con barra de progreso); **lista editorial de servicios** con filtros (All / Homes / Properties / Floors) y una foto que sigue al cursor; banda para property managers con un **reporte de cierre** que se va palomeando y se firma solo; **antes/después a todo lo ancho**; **carrete horizontal de proyectos**; **selector de sistema epóxico** con muestra circular que gira; área de servicio en tarjetas + mapa con pin que pulsa; FAQ con acordeón nativo; CTA final partido (texto + formulario con selector Home / Property / Business / Floor); footer con el **wordmark gigante**.
- En v3 el texto del iniciador: título **What are we painting?** · opciones **My home** (Interior, exterior, cabinets) · **A property I manage** (Turns, HOAs, common areas) · **My business** (Office, retail, warehouse) · **An epoxy floor** (Garage or commercial) · campo **City or ZIP code** · botón **Continue** · debajo **Prefer to talk? (951) 564-9466**. Paso 2: el formulario A, B o C de la sección 5.2 según la opción; paso 3: datos de contacto. Es un componente React.
- En v3 la sección de reseñas se titula **Clients who got exactly what the scope said.**; el resto del copy es el de esta sección.
- En v3 el reporte de cierre dice "ejemplo" y no lleva nombres reales; los renglones son: Resident notice sent · Walkways and vehicles protected · Stucco cracks repaired · Body, trim and doors painted · Punch list closed · Photos sent to manager, y la firma "Property Manager · Accepted · date".

**Meta title (58):** `Painting Contractor in Perris & Riverside County | AM PRO`
**Meta description (152):** `Licensed, family-owned painters in Perris, CA. Residential and commercial interior and exterior painting, apartment turns, HOA repaints and epoxy floors.`
**Keyword principal:** painting contractor Riverside County · **secundarias:** painters Perris CA, house painters Menifee, commercial painting Riverside County, epoxy garage floor Perris

**Hero** (izquierda texto; derecha foto grande `[foto: exterior terminado de casa en Riverside County, de AM PRO]` con la "hoja de alcance" encima)
- Etiqueta: `Perris, CA · Serving Riverside County since 2020`
- **H1:** Homes and properties painted to a written scope.
- Texto: AM PRO Painting is a family-owned, licensed painting contractor based in Perris. Before the first coat, you get it in writing: what we protect, what we repair, what we finish and how we hand it back.
- Botones: **Get a Free Estimate** · **Call (951) 564-9466**
- Debajo de los botones, chico: `CSLB Lic. #1073940 · Licensed & Bonded`
- **Hoja de alcance** (tarjeta blanca con borde, encima de la foto; estilo documento):
  - Título: `Scope sheet — every project`
  - ✓ **Protected:** floors, furniture, fixtures, landscaping
  - ✓ **Repaired:** drywall, texture, wood rot, stucco cracks
  - ✓ **Finished:** products, sheen and colors listed by area
  - ✓ **Signed off:** final walk-through with you
  - Pie: `Changes only with your written approval.`

**Selector de camino** (4.0) con título: **Where are we painting?**

**Tira de confianza** (4.0)

**Reseñas** (4.0)

**Dos caminos, una forma de trabajar** (dos columnas grandes; izquierda fondo `surface`/blanco, derecha `brand`)
- H2: **Two kinds of clients. One standard.**
- Columna Homes:
  - H3: **For your home**
  - Know what gets protected, what gets repaired and what will be finished before the crew arrives. We cover floors and furniture, fix the surfaces that need it and walk every room with you at the end.
  - Lista: Interior painting · Exterior painting · Cabinets & stair rails · Drywall & texture repair · Free color consultation
  - Link: **Explore residential painting →**
- Columna Properties:
  - H3: **For your property**
  - A repaint your staff, residents and tenants can plan around. Each phase has a start date, a handoff, a point of contact and a sign-off you can forward to the owner or the board.
  - Lista: Apartment turns · Common areas & corridors · Phased HOA exteriors · Retail, office & warehouse repaints
  - Link: **Explore commercial painting →**

**Cómo trabajamos** (línea de tiempo horizontal de 5 pasos; la línea se llena con el color `action` al hacer scroll)
- H2: **From walk-through to sign-off.**
- Texto: Every AM PRO project follows the same five steps, whether it is one bedroom or a building.
1. **Walk-through.** We visit, measure and look at the surfaces with you. Free.
2. **Written scope.** Your estimate lists prep, repairs, products, colors and what is not included.
3. **Prep & protect.** Floors, furniture, fixtures and plants are covered before any paint is opened.
4. **Paint.** Our crew applies the system in the scope. No surprises, no swapped products.
5. **Walk & sign-off.** We walk the finished work with you, fix the punch list and hand it back clean.

**Pisos epóxicos** (banda oscura `ink` en v1 / `brand` en v2, con 4 muestras de acabado)
- Etiqueta: `Epoxy floor systems`
- H2: **Floors specified for how they are used.**
- Texto: A garage that takes oil and tire marks and a showroom that needs to reopen on schedule need different systems. Tell us about the space and the concrete, and we will recommend flake, quartz, metallic or solid color.
- 4 muestras (gris placeholder con nombre): **Flake** — Decorative chips, textured and forgiving. · **Quartz** — Colored quartz broadcast for a dense, durable surface. · **Metallic** — A poured, flowing finish for showrooms and living spaces. · **Solid Color** — One clean color, two coats, easy to maintain.
- Botón: **Tell Us About Your Floor** (→ `/epoxy-flooring/#floor-form`)

**Proyectos** (3 tarjetas; la primera con deslizador antes/después)
- H2: **Recent work in Riverside County.**
- Tarjetas: `[PENDIENTE: 3 proyectos reales con ciudad, tipo y alcance]`. Formato de cada tarjeta: foto · etiqueta (Exterior · Menifee) · título ("Full exterior repaint, two-story stucco home") · 1 línea de alcance ("Pressure wash, stucco crack repair, two coats, trim in semi-gloss").
- Link: **See all projects →**

**Marcas** (4.0)

**Área de servicio** (lista con distancias desde Perris + mapa gris)
- H2: **Based in Perris. Painting across Riverside County.**
- Texto: Our crews start every day from Perris, so most of the county is a short drive away.
- Lista (2 columnas): Perris (home base) · Menifee — 7 mi · Moreno Valley — 9 mi · Hemet — 14 mi · Riverside — 14 mi · Murrieta — 15 mi `[CONFIRMAR]` · Corona — 20 mi · Temecula — 21 mi · Lake Elsinore · San Jacinto · Wildomar · Canyon Lake
- Nota chica: `Distances are straight-line from Perris. Larger commercial projects outside the county by request.`
- Link: **See service areas →**

**FAQ** (4 primeras de 4.15, acordeón, schema FAQPage)

**CTA final** (4.0) con formulario corto a la derecha (ContactForm, ver 5.2)

---

### 4.2 Residential Painting (hub) — `/residential-painting/`
**Meta title:** `Residential Painting in Riverside County | AM PRO Painting`
**Meta description:** `Interior and exterior house painting in Perris, Menifee, Moreno Valley and across Riverside County. Written scope, careful prep and a free estimate.`
**Keywords:** house painters Riverside County, residential painting Perris CA, home painters near me

- **H1:** House painting with nothing left to guess.
- Intro: Painting a home should not mean wondering what is under the drop cloth. Before we start, you get a written scope: rooms or walls, repairs, products, colors and sheen. During the job, your home is covered and cleaned up every day. At the end, we walk it with you.
- Botones: **Get a Free Estimate** · **Book a Free Color Consultation**
- H2: **What we paint**
  - Tarjetas → Interior Painting · Exterior Painting · Cabinet & Stair Rail Painting · Repairs & Surface Prep · Color Consultation (1 línea cada una, tomar del H1 de cada página)
- H2: **What gets protected**
  - Floors and carpets covered with drop cloths and paper · Furniture moved and wrapped · Outlets, switch plates and hardware removed and replaced · Windows, fixtures and landscaping masked or covered · Work areas cleaned at the end of each day
- H2: **What gets repaired before we paint**
  - Nail holes and dents · Drywall cracks and patches with texture matched · Wood rot on trim and fascia (minor carpentry) · Peeling and failing paint scraped and primed · Hairline stucco cracks
- H2: **Ready to sell, or staying for years?** 
  - Texto: Tell us. If you are listing soon, we focus on clean, neutral colors and the rooms buyers see first. If you are staying, we talk about durability, washable finishes and colors you will still like in five years.
- Proyectos residenciales · Reseñas · FAQ residenciales (4.15: #1, #2, #5, #6, #7) · CTA final
- Imagen hero: `[foto: sala o cocina terminada]` alt: "Living room freshly painted by AM PRO Painting in Riverside County"

### 4.3 Interior Painting — `/residential-painting/interior-painting/`
**Meta title:** `Interior House Painting in Perris & Riverside County | AM PRO`
**Meta description:** `Walls, ceilings, trim and doors painted with full furniture and floor protection. Licensed, family-owned painters. Free in-home estimate.`
**Keywords:** interior painting Riverside County, interior house painters Perris, ceiling painting, room painting cost Riverside

- **H1:** Interior painting with your home protected first.
- Intro: Walls, ceilings, trim, doors and baseboards, one room or the whole house. We move and cover furniture, protect floors, patch and sand before we paint, and leave each room ready to use.
- H2: **What is included**
  - Furniture moved to the center and covered · Floors covered wall to wall · Holes, cracks and dents patched and sanded · Texture matched on drywall repairs · Caulk on trim gaps · Primer where the surface needs it · Two finish coats unless the scope says otherwise · Daily cleanup and a final walk-through
- H2: **Choosing the right finish**
  - Flat / matte — Ceilings and low-traffic rooms. Hides small wall imperfections.
  - Eggshell — Living rooms and bedrooms. A soft look that wipes clean.
  - Satin — Kitchens, bathrooms, hallways and kids' rooms. Easier to scrub.
  - Semi-gloss — Trim, doors and cabinets. Tough and easy to clean.
  - Nota: The scope lists the sheen for each area, so there are no surprises when the paint goes on.
- H2: **Living at home while we paint**
  - We work room by room so you always have a usable space. We agree on start and finish times each day, keep the paint and supplies in one area, and tell you when a room is ready to use again.
- FAQ: #1, #2, #3, #6 · Proyectos interiores · CTA
- Alt hero: "Interior walls and trim painted by AM PRO Painting in a Perris home"

### 4.4 Exterior Painting — `/residential-painting/exterior-painting/`
**Meta title:** `Exterior House Painting in Riverside County | AM PRO Painting`
**Meta description:** `Stucco, siding, trim and fascia painted for the Inland Empire sun. Power washing, crack and wood rot repair included in your written scope.`
**Keywords:** exterior house painting Riverside County, stucco painting Perris, exterior painters Menifee, exterior painting Temecula

- **H1:** Exterior painting built for Inland Empire sun.
- Intro: Heat and sun are hard on paint here. A lasting exterior job starts with prep: washing, scraping, repairing and priming. We put every step in writing, then protect your landscaping, windows and driveway while we work.
- H2: **Our exterior prep, step by step**
  1. Power wash to remove dirt, chalking and loose paint.
  2. Scrape and sand failing areas; prime bare spots.
  3. Repair hairline stucco cracks and minor wood rot on fascia and trim.
  4. Caulk gaps around windows, doors and trim.
  5. Mask windows, fixtures and plants; cover walkways and driveway.
  6. Apply the coating system listed in your scope.
  7. Walk the house with you and finish the punch list.
- H2: **Surfaces we paint**
  - Stucco · Wood and fiber cement siding · Fascia, eaves and trim · Garage and entry doors · Block walls and fences · Railings and wrought iron
- H2: **HOA colors? We check first.**
  - Many Riverside County communities require approved colors. Send us your HOA's color list or approval letter and we will match it, or help you prepare the color request.
- FAQ: #2, #4, #5, #8 · Proyectos exteriores · CTA
- Alt hero: "Two-story stucco home exterior repainted by AM PRO Painting in Menifee" `[ajustar ciudad a la foto real]`

### 4.5 Cabinet & Stair Rail Painting — `/residential-painting/cabinet-painting/`
**Meta title:** `Cabinet & Stair Rail Painting in Riverside County | AM PRO`
**Meta description:** `Refresh kitchen and bathroom cabinets and stair rails without replacing them. Careful prep, durable finishes and a free estimate in Perris and nearby.`
**Keywords:** cabinet painting Riverside County, kitchen cabinet painting Perris, stair railing painting, banister painting

- **H1:** New-looking cabinets and stair rails, without the remodel.
- Intro: Painting cabinets and rails is detail work. Doors and hardware come off, every surface is cleaned and sanded, and the finish goes on in thin, even coats so it holds up to daily use.
- H2: **How we paint cabinets**
  1. Remove doors, drawers and hardware; label everything.
  2. Degrease and clean all surfaces.
  3. Sand and fill dents and gaps.
  4. Prime with a bonding primer.
  5. Apply a hard, cabinet-grade finish.
  6. Reinstall doors and hardware and adjust.
- H2: **Stair rails and banisters**
  - Wood rails, spindles and newel posts sanded and painted or stained. Wrought-iron rails cleaned and repainted. We protect the stairs and walls around them.
- H2: **Staining instead of paint?** Texto: If you want to keep the wood grain, we also offer wood staining. Ask about it during your estimate. (link a `/repairs-and-prep/#wood-staining`)
- FAQ: #3, #9 · CTA

### 4.6 Repairs & Surface Prep — `/repairs-and-prep/`
**Meta title:** `Drywall Repair, Wood Rot & Surface Prep | AM PRO Painting`
**Meta description:** `Drywall and texture repair, wallpaper removal, wood rot fixes, power washing, stucco repair and wood staining in Riverside County. Licensed painters.`
**Keywords:** drywall repair Perris CA, texture matching drywall, wallpaper removal Riverside, wood rot repair fascia, power washing house before painting

- **H1:** The repairs that make paint last.
- Intro: Paint only looks as good as the surface under it. These services can be part of a painting project or booked on their own.
- H2 `#drywall-repair` **Drywall repair & texture matching** — Holes, cracks, water-damage patches and corner bead. We match the existing texture (orange peel, knockdown or smooth) so the repair disappears under paint.
- H2 `#wallpaper-removal` **Wallpaper removal** — We remove the paper and the glue, repair the wall underneath and prepare it for paint. No shortcuts that leave ridges or residue.
- H2 `#wood-rot` **Minor carpentry & wood rot repair** — Rotted fascia, trim, window sills and door frames cut out and replaced before painting, so the new paint does not cover a soft spot.
- H2 `#power-washing` **Power washing & stucco repair** — Exterior surfaces washed to remove dirt and chalking. Hairline stucco cracks filled and blended before the coating goes on.
- H2 `#wood-staining` **Wood staining** — Doors, fences, pergolas, decks and rails stained or sealed to bring back the wood and protect it from sun.
- H2 **Not sure what your walls need?** Texto: We will look at it during the free estimate and list each repair separately, so you can see what is needed now and what can wait.
- FAQ: #6, #10 · CTA

### 4.7 Color Consultation — `/color-consultation/`
**Meta title:** `Free Color Consultation in Riverside County | AM PRO Painting`
**Meta description:** `Not sure which colors to choose? Book a free in-home color consultation and color matching with AM PRO Painting in Perris and nearby cities.`
**Keywords:** free color consultation painter, paint color matching Riverside, exterior paint color ideas Inland Empire

- **H1:** Choose your colors with someone who has seen them on real walls.
- Intro: Colors look different on a chip, on a screen and on your wall at 4 p.m. Our free in-home consultation helps you pick colors and sheens that work with your light, your floors and your HOA rules.
- H2: **What happens in the consultation**
  - We look at the rooms or the exterior in daylight · We bring physical color samples · We check HOA requirements if you have them · We match an existing color if you need to touch up or extend it · You leave with the color names and sheen for each area, written into your estimate
- Botón: **Book a Free Color Consultation** (→ `/free-estimate/?type=color`)
- FAQ: #7 · CTA

### 4.8 Commercial Painting (hub) — `/commercial-painting/`
**Meta title:** `Commercial Painting in Riverside County | AM PRO Painting`
**Meta description:** `Apartment turns, HOA repaints and commercial property painting in Riverside County. Phased schedules, documented handoffs, licensed and bonded crews.`
**Keywords:** commercial painting Riverside County, commercial painters Inland Empire, property management painting contractor, HOA painting contractor

- Etiqueta: `For property managers, HOAs, owners & GCs`
- **H1:** A repaint your residents and tenants can plan around.
- Intro: When you manage a property, the risk is not the paint. It is a missed move-in, a complaint from a resident or a phase that runs into the next one. We plan every job with a start, a handoff, a point of contact and a sign-off you can forward to the owner or the board.
- Botones: **Request a Site Walk** · **Get Our Vendor Packet** `[CONFIRMAR]`
- H2: **What we take on**
  - Tarjeta **Apartment Turns** — Vacant units painted, touched up and handed back ready for the next lease. → `/commercial-painting/apartment-turns/`
  - Tarjeta **HOA & Community Repaints** — Buildings, walls, gates and common areas repainted in phases, with resident notice built into the schedule. → `/commercial-painting/hoa-painting/`
  - Tarjeta **Commercial Property Repaints** — Retail, office and warehouse interiors and exteriors, scheduled around your hours. → `/commercial-painting/property-repaints/`
  - Tarjeta **Epoxy Floors** — Showrooms, storefronts, commercial kitchens and warehouses. → `/epoxy-flooring/`
- H2: **What every commercial job includes**
  - **Written scope with exclusions.** Areas, surfaces, products, colors and what is not included.
  - **A phase plan.** Start date, sequence, access needs and expected handoff for each area.
  - **One point of contact.** One person from AM PRO answers your calls for the whole job.
  - **Resident and tenant coordination.** We agree with you who gives notice and when.
  - **Punch list and sign-off.** We walk each phase with your team and close it in writing.
  - **Paperwork ready.** License, bond and certificate of insurance on request. `[CONFIRMAR COI]`
- H2: **Start with one building, one turn or one phase.**
  - Texto: You do not have to hand us a portfolio to find out how we work. Give us one unit, one common area or one exterior phase. Judge the schedule, the communication and the closeout, then decide on the next one.
- Proyectos comerciales `[PENDIENTE: 3–5 casos con permiso]` · FAQ comerciales (#11–#14) · CTA comercial
- Imagen hero: `[foto: edificio de departamentos o centro comercial pintado por AM PRO]` alt: "Apartment community exterior repainted by AM PRO Painting in Riverside County"

### 4.9 Apartment Turns — `/commercial-painting/apartment-turns/`
**Meta title:** `Apartment Turnover Painting in Riverside County | AM PRO`
**Meta description:** `Make-ready painting for vacant units in Perris, Moreno Valley, Riverside and nearby. Paint match, touch-ups and a ready unit before the next move-in.`
**Keywords:** apartment turnover painting, make ready painting Riverside County, unit turn painters Moreno Valley, apartment painting contractor Inland Empire

- **H1:** Units painted and ready before the next move-in.
- Intro: A turn has a hard deadline: the next lease. Tell us the release date, the unit type, the condition and when you need it back. We confirm what we can deliver before we commit, and we hand it back with keys, paint match and touch-ups done.
- H2: **What we need from you to quote a turn**
  - Unit release date and expected handback · Unit type and size · Current condition (photos help) · Your standard colors and sheens · Access and key process · Other trades working in the unit
- H2: **What you get back**
  - Walls, ceilings, trim and doors painted to your property standard · Holes and dings patched · Paint matched to your existing colors · Floors, fixtures and appliances protected · Unit cleaned of our materials · Sign-off with photos when you need them
- H2: **Same standard, every unit.** Texto: We keep your colors, sheens and product list on file, so unit 12 looks like unit 112.
- CTA: **Request a Site Walk** · **Get Our Vendor Packet**
- FAQ: #11, #12, #13

### 4.10 HOA & Community Repaints — `/commercial-painting/hoa-painting/`
**Meta title:** `HOA & Community Repainting in Riverside County | AM PRO`
**Meta description:** `Phased exterior repaints for HOAs and communities in Riverside County. Board-ready proposals, resident notice planning and a closeout record per area.`
**Keywords:** HOA painting contractor Riverside County, community repaint Inland Empire, condo exterior painting, HOA repaint bid

- **H1:** Phased repaints your board can approve and your residents can plan around.
- Intro: HOA projects run on budgets, board meetings and resident notice. We build the proposal around your calendar: phases by building or area, who notifies residents and when, controlled access and a closeout record for each phase.
- H2: **How an HOA repaint works with us**
  1. Site walk with the manager and, if you want, a board member.
  2. Proposal by phase, with products, colors and exclusions, ready to present to the board.
  3. Resident notice schedule agreed with management.
  4. Work by building or area, with daily cleanup and safe walkways.
  5. Walk-through and written closeout for each phase.
- H2: **What we paint in communities** — Building exteriors · Perimeter and block walls · Gates, railings and wrought iron · Carports and garages · Pool areas and clubhouse interiors · Curbs and parking-lot markings `[CONFIRMAR si las hacen]`
- CTA: **Request a Site Walk**
- FAQ: #12, #13, #14

### 4.11 Commercial Property Repaints — `/commercial-painting/property-repaints/`
**Meta title:** `Commercial Property Painting in Riverside County | AM PRO`
**Meta description:** `Office, retail, restaurant and warehouse painting in Riverside County, scheduled around your business hours. Licensed, bonded, written scope.`
**Keywords:** commercial painting contractor Riverside, office painting Perris, retail store painting Inland Empire, warehouse painting Riverside County

- **H1:** Commercial repaints scheduled around your business.
- Intro: A tenant move-in, a reopening, a new brand or a lease milestone. Whatever is driving the repaint, we work to your date and your hours, so customers and staff are not working around us.
- H2: **Spaces we paint** — Offices and suites · Retail stores and storefronts · Restaurants · Medical and service businesses · Warehouses and light industrial interiors · Building exteriors
- H2: **For general contractors** — Texto: We bid with a clear scope and exclusions, a realistic schedule and the crew we will actually send. Send us the plans or the scope and the bid date.
- CTA: **Request a Site Walk**
- FAQ: #11, #14

### 4.12 Epoxy Floors (hub) — `/epoxy-flooring/`
**Meta title:** `Epoxy Garage & Commercial Floors in Riverside County | AM PRO`
**Meta description:** `Flake, quartz, metallic and solid color epoxy floors for garages, showrooms and commercial spaces in Perris and Riverside County. Free estimate.`
**Keywords:** epoxy garage floor Perris, epoxy flooring Riverside County, garage floor coating Menifee, metallic epoxy floor, commercial epoxy flooring Inland Empire

- **H1:** Epoxy floors specified around traffic, concrete and reopening time.
- Intro: A good floor starts with the concrete under it. We look at the slab, ask how the space is used and how soon you need it back, then recommend the system. Decorative garage floors and commercial floors are different jobs, and we treat them that way.
- H2: **Four systems** (4 tarjetas con foto real del acabado `[PENDIENTE]`, link a cada página)
- H2: **Garage or commercial?**
  - **Garage & home:** Garages, patios, porches and laundry rooms. Resists oil stains, tire marks and dirt, and cleans with a mop.
  - **Commercial:** Showrooms, storefronts, commercial kitchens, clinics and warehouses. We ask about traffic, cleaning, slip resistance and when the space has to reopen before we recommend a system.
- H2: **Our floor process** — 1. Inspect the concrete and check for moisture and cracks `[CONFIRMAR prueba de humedad]` · 2. Grind or prepare the surface so the coating bonds · 3. Repair cracks and pits · 4. Apply base coat and broadcast or pour the finish · 5. Apply the top coat · 6. Walk the floor with you and give care instructions
- H2 `#colors` **Colors and blends** — `[PENDIENTE: carta de colores del proveedor de epóxico; hoy está en /color-chart en Wix]`
- H2 `#floor-form` **Tell us about your floor** — Formulario técnico (5.2-B)
- FAQ: #15, #16 · CTA

### 4.12a–d Páginas de sistemas (estructura igual; ~250 palabras cada una)
**Flake** `/epoxy-flooring/flake/` · Meta title `Flake Epoxy Garage Floors in Riverside County | AM PRO` · H1: **Flake epoxy floors: textured, forgiving and easy to keep clean.** · Texto: Colored vinyl flakes are broadcast into the base coat and sealed with a clear top coat. The texture hides dust and small imperfections, adds grip and comes in dozens of blends. It is the most popular choice for garages. · Ideal for: garages, laundry rooms, patios, porches, showrooms.
**Quartz** `/epoxy-flooring/quartz/` · Meta title `Quartz Epoxy Floors in Riverside County | AM PRO Painting` · H1: **Quartz epoxy floors for areas that work hard.** · Texto: Colored quartz granules are broadcast into the resin and sealed for a dense, textured surface. A good fit where you want a decorative look with extra grip. · Ideal for: commercial kitchens, restrooms, storefronts, pool decks, walkways.
**Metallic** `/epoxy-flooring/metallic/` · Meta title `Metallic Epoxy Floors in Riverside County | AM PRO Painting` · H1: **Metallic epoxy floors with a finish no two rooms share.** · Texto: Metallic pigments are worked into a poured resin to create depth and movement. Each floor is one of a kind. · Ideal for: showrooms, offices, living spaces, garages that double as display space.
**Solid Color** `/epoxy-flooring/solid-color/` · Meta title `Solid Color Epoxy Floors in Riverside County | AM PRO` · H1: **Solid color epoxy: one clean color, easy to maintain.** · Texto: A double-layer, single-color coating that brightens the space and cleans easily. A practical option for work areas and storage. · Ideal for: warehouses, storage rooms, workshops, garages.
Cada una: H2 "Where it works" (lista), H2 "How it is installed" (los 6 pasos de 4.12 resumidos), H2 "Is it right for your space?" → formulario técnico. **Sin años de duración ni tiempos de curado** hasta que el cliente dé la ficha técnica del fabricante.

### 4.13 Service Areas (hub) — `/service-areas/`
**Meta title:** `Painting Service Areas in Riverside County | AM PRO Painting`
- **H1:** Painting contractor serving Riverside County from Perris.
- Texto: AM PRO Painting is based at 916 Regency St. in Perris. Our crews paint homes, apartment communities and commercial properties in these cities:
- Ciudades con página: Perris · Menifee · Moreno Valley · Riverside · Temecula
- También: Hemet · Corona · Murrieta `[CONFIRMAR]` · Lake Elsinore · San Jacinto · Wildomar · Canyon Lake
- Texto: Do not see your city? Call (951) 564-9466. For larger commercial projects we travel beyond the county.

### 4.14 Páginas de ciudad (cada una con texto propio, ~350 palabras, 1 proyecto local cuando exista)
**Perris** `/service-areas/perris/` · Meta title `Painters in Perris, CA | AM PRO Painting` · H1: **Perris painters, based right here on Regency Street.** · Texto: Perris is home base. Our office and crews start every day at 916 Regency St., so a walk-through in Perris can usually happen quickly `[no prometer tiempo]`. We paint single-family homes in neighborhoods like `[CONFIRMAR: Villages of Avalon, Green Valley, May Ranch]`, as well as apartment communities and commercial buildings along the 215 corridor. · H2: **Painting in Perris** (interior, exterior, epoxy garages, apartments) · H2: **Why a local painter matters** — the same family business answers the phone, does the estimate and walks the job at the end.
**Menifee** `/service-areas/menifee/` · Meta title `House Painters in Menifee, CA | AM PRO Painting` · H1: **House painting in Menifee, 7 miles from our shop.** · Texto: Many Menifee homes are in planned communities with HOA color rules. We check the approved palette before we start and help you submit the color request if needed. Exterior repaints, interiors, cabinets and epoxy garage floors. · H2: **HOA communities in Menifee** · H2: **Exterior painting in the Menifee sun**
**Moreno Valley** `/service-areas/moreno-valley/` · Meta title `Painters in Moreno Valley, CA | AM PRO Painting` · H1: **Painting homes and rentals in Moreno Valley.** · Texto: Moreno Valley has a large mix of owner-occupied homes and rental properties. We repaint homes for owners and turn units for property managers on a schedule they can count on. · H2: **For homeowners** · H2: **For landlords and property managers**
**Riverside** `/service-areas/riverside/` · Meta title `Painting Contractor in Riverside, CA | AM PRO Painting` · H1: **Residential and commercial painting in Riverside.** · Texto: From older homes near downtown to apartment communities and offices, Riverside projects vary. Older homes may need more prep and, if built before 1978, lead-safe practices `[CONFIRMAR RRP]`. Commercial repaints are scheduled around business hours. · H2: **Older homes need more prep** · H2: **Commercial painting in Riverside**
**Temecula** `/service-areas/temecula/` · Meta title `House Painters in Temecula, CA | AM PRO Painting` · H1: **Exterior and interior painting in Temecula.** · Texto: Temecula homes take a lot of sun. A careful exterior job with the right coating system makes the difference. We also paint interiors, cabinets and install epoxy garage floors. · H2: **Exterior repaints in Temecula** · H2: **Epoxy garage floors in Temecula**
Regla para Dani: no copiar el mismo párrafo entre ciudades; cada página tiene su H1, su intro y sus dos H2 propios. Si hay un proyecto real en la ciudad, va arriba del CTA.

### 4.15 FAQ — `/faq/` (schema FAQPage; en el Home van #1, #2, #4, #11)
1. **Are your estimates really free?** Yes. We visit, look at the surfaces and send a written estimate at no cost and with no obligation.
2. **What does the written estimate include?** The areas and surfaces, the prep and repairs, the products, colors and sheens, what is not included, and the price. If anything changes during the job, we ask for your written approval first.
3. **Do I need to move my furniture?** No. We move furniture to the center of the room and cover it. We ask you to put away small valuables and fragile items.
4. **Are you licensed and insured?** AM PRO Painting holds California CSLB license #1073940 and is licensed and bonded. `[CONFIRMAR: "Our crews are covered by general liability and workers' compensation insurance, and we can send a certificate of insurance on request."]`
5. **Do you offer a warranty?** `[CONFIRMAR términos]` Yes. Our painting work carries a 2-year written warranty. The terms are included with your estimate.
6. **Do you repair drywall and wood before painting?** Yes. Drywall patches and texture matching, minor wood rot on trim and fascia, and hairline stucco cracks are listed in your scope as separate items.
7. **Can you help me choose colors?** Yes. We offer a free in-home color consultation and can match an existing color.
8. **My HOA has approved colors. Can you work with that?** Yes. Send us the approved palette or the approval letter, and we will follow it.
9. **Can you paint kitchen cabinets?** Yes. We remove doors and hardware, clean, sand and prime, and finish with a durable cabinet-grade coating.
10. **Do you remove wallpaper?** Yes. We remove the paper and glue, repair the wall and prepare it for paint.
11. **Do you work with property managers and HOAs?** Yes. We paint apartment turns, common areas and phased exterior repaints, with a written scope, a phase schedule and a sign-off for each phase.
12. **Can you work while residents or tenants are on site?** Yes. We plan access, notice and safe walkways with your team before we start.
13. **Can you send a W-9 and certificate of insurance?** `[CONFIRMAR]` Yes. Ask for our vendor packet.
14. **What areas do you cover for commercial work?** Riverside County first. Larger projects in nearby areas are reviewed case by case.
15. **Which epoxy system is best for my garage?** Flake is the most popular for garages: textured, forgiving and easy to clean. We recommend the system after we look at the concrete.
16. **Do you install epoxy in commercial spaces?** Yes. Tell us the type of space, the traffic, the cleaning routine and when it has to reopen, and we will recommend a system.
17. **Do you speak Spanish?** `[CONFIRMAR]` Yes. Sí, hablamos español. Call (951) 564-9466.
18. **Is lead paint a concern in older homes?** `[Solo si tienen EPA RRP]` Homes built before 1978 may have lead-based paint. We follow EPA lead-safe work practices on those projects.

### 4.16 Free Estimate — `/free-estimate/`
**Meta title:** `Free Painting Estimate | AM PRO Painting, Perris CA`
- **H1:** Get a free, written painting estimate.
- Texto: Tell us about the project. We will call you to schedule a walk-through, then send a written scope and price.
- Selector de camino (4.0) arriba del formulario; según el chip, el formulario cambia (5.2). Con `?type=color` llega preseleccionado "Color consultation".
- A la derecha: teléfono grande, "Prefer to talk? Call (951) 564-9466" · horario `[PENDIENTE]` · los 5 pasos resumidos.

### 4.17 Projects — `/projects/` y `/projects/{slug}/`
- Tipo de post `project` con campos: tipo (Interior / Exterior / Cabinets / Apartment turn / HOA / Commercial / Epoxy), ciudad, tipo de propiedad, alcance (lista), restricciones del sitio (ej. "occupied building, residents notified 72 hours ahead"), productos, fotos antes/durante/después, permiso de publicación (sí/no; si no, no se publica).
- **H1:** Projects across Riverside County.
- Filtros: All · Homes · Properties & HOAs · Commercial · Epoxy Floors
- Plantilla de caso: H1 = "{Alcance} in {Ciudad}" · Ficha (tipo, ciudad, alcance, duración `[solo si el cliente lo da]`) · "The challenge" · "What we did" · "Handoff" · fotos · reseña del cliente si existe.

### 4.18 About — `/about/`
**Meta title:** `About AM PRO Painting | Family-Owned Painters in Perris, CA`
- **H1:** A painter's company, started by a painter.
- Texto: AM PRO stands for Antonio Martínez. Antonio spent `[CONFIRMAR: X]` years painting for other contractors as a subcontractor, doing the work and seeing how projects were run. In 2020 he started AM PRO Painting with his family, and in 2021 the company received its California contractor license, #1073940.
- Texto: Today AM PRO paints homes, apartment communities and commercial properties across Riverside County from our base in Perris. The goal has not changed since the first job: do what we promised, protect the client's property and leave them happy with the result.
- H2: **What we hold ourselves to**
  - **Responsibility.** Every crew member is insured `[CONFIRMAR]`, so you and your property are protected.
  - **Honesty.** The scope is in writing. If something changes, you approve it before we do it.
  - **Commitment.** We walk the finished work with you and fix the punch list before we call it done.
- H2: **The people** `[PENDIENTE: foto de Antonio y Brenda, foto del equipo con uniforme]`
- Tira de marcas · Reseñas · CTA
- (Fuente: branding, "¿Cómo nació la empresa?" y valores Responsabilidad, Honestidad, Compromiso.)

### 4.19 Contact — `/contact/`
- **H1:** Talk to AM PRO Painting.
- Main (951) 564-9466 · Office (951) 564-9467 · correo · 916 Regency St., Perris, CA 92571 `[mostrar solo si reciben clientes]` · Hours `[PENDIENTE]` · mapa · formulario corto (5.2-A).

### 4.20 Vendor Packet — `/commercial-painting/vendor-packet/` `[CONFIRMAR que existe]`
- **H1:** Vendor packet for property managers.
- Texto: Setting us up as a vendor? Request our packet with W-9, certificate of insurance, license information and references. Tell us the property and we will send it within one business day `[CONFIRMAR plazo]`.
- Formulario: nombre, empresa, propiedad(es), correo, teléfono, ¿necesita "additional insured"? (sí/no).

### 4.21 Página en español — `/es/` `[CONFIRMAR quién atiende en español]`
- **H1:** Pintores en Riverside County que hablan su idioma.
- Texto: AM PRO Painting es una empresa familiar de Perris con licencia de contratista de California (CSLB #1073940). Pintamos casas por dentro y por fuera, gabinetes, pisos epóxicos y propiedades comerciales. Antes de empezar, le entregamos por escrito qué vamos a proteger, qué vamos a reparar y cómo queda terminado.
- Botón: **Llame al (951) 564-9466** · **Pida su estimado gratis**
- `hreflang` es-US ↔ en-US con el Home.

---

## 5. Textos de apoyo (todo redactado)

### 5.1 Chatbot — guion (React; corto, botones rápidos)
- Saludo: **Hi! I'm the AM PRO assistant. What are we painting?**
- Botones: `My home` · `A property I manage` · `My business` · `An epoxy floor` · `Talk to a person`
- **My home →** Great. Is it inside, outside or both? `Interior` · `Exterior` · `Both` · `Cabinets` → What city is the home in? [texto] → Want a free estimate? Leave your name and phone and we will call to schedule a walk-through. [nombre, teléfono, correo opcional] → **Thanks, {name}. We will call you during business hours. If it's urgent, call (951) 564-9466.**
- **A property I manage →** What kind of work? `Unit turn` · `Common areas` · `Exterior repaint` · `Other` → How many units or buildings, roughly? [texto] → When do you need it done? [texto] → Name, company, phone and email [campos] → **Thanks. We will reach out to schedule a site walk. Need our W-9 and COI? Ask for our vendor packet.**
- **My business →** What type of space? `Office` · `Retail` · `Restaurant` · `Warehouse` · `Other` → Do you need the work done after hours? `Yes` · `No` · `Not sure` → datos → mismo cierre que propiedad.
- **An epoxy floor →** Is it a garage or a commercial space? → About how many square feet? → Any cracks, stains or old coating? `Yes` · `No` · `Not sure` → datos → **Thanks. We will call to set up a time to look at the concrete.**
- **Talk to a person →** Call us at (951) 564-9466 (main) or (951) 564-9467 (office). Hablamos español. `[CONFIRMAR]`
- Preguntas libres que contesta (de la FAQ): licencia, garantía `[CONFIRMAR]`, estimado gratis, ciudades, colores, muebles, HOA.
- Nunca da precios. Si preguntan precio: **Every project is different, so we price after a free walk-through. The estimate is written and itemized, with no obligation.**

### 5.2 Formularios (ContactForm React, EmailJS + reCAPTCHA v3)
**A. Free Estimate (residencial / general)** — Campos: Project type (Interior painting · Exterior painting · Interior & exterior · Cabinets / stair rails · Repairs & prep · Color consultation · Other) · City · Name · Phone · Email · Best time to call (Morning · Afternoon · Evening) · Tell us about the project (opcional) · Photos (opcional, hasta 5) · Checkbox: "I agree to be contacted about my estimate by phone, text or email."
**B. Floor form (epoxy)** — Space type (Garage · Patio / porch · Showroom / retail · Commercial kitchen · Warehouse · Other) · Approx. square feet · Concrete condition (New · Good · Cracks or pits · Existing coating · Not sure) · System of interest (Flake · Quartz · Metallic · Solid color · Recommend one) · When does the space need to be back in use? · City · Name · Phone · Email · Photos
**C. Site Walk (comercial)** — Property type (Apartment community · HOA / condo · Retail · Office · Warehouse · Other) · Scope (Unit turns · Common areas · Exterior repaint · Interior repaint · Other) · Number of units or buildings · Target start date · Your role (Property manager · HOA board / manager · Owner · General contractor · Other) · Company · Name · Phone · Email · Property address or city · Notes
- Botón: **Send My Request** (A y B) · **Request a Site Walk** (C)
- Error de campo: "Please add your {field}." · Teléfono: "Please enter a 10-digit phone number."
- Error de envío: "Something went wrong and your request was not sent. Please call us at (951) 564-9466."
- Éxito → redirige a `/thank-you/`: **H1: Thanks, we got your request.** Texto: We will call you to schedule your walk-through. If you need us sooner, call (951) 564-9466.

### 5.3 Correos de EmailJS
**Al cliente (auto-reply)** — Asunto: `We got your request — AM PRO Painting` · Cuerpo: Hi {name}, thanks for contacting AM PRO Painting. We received your request for {project_type} in {city}. We will call you at {phone} to schedule a walk-through. After the visit you will receive a written estimate that lists the prep, repairs, products and colors. Questions? Call (951) 564-9466 or reply to this email. — The AM PRO Painting team · CSLB Lic. #1073940
**Al negocio** — Asunto: `New {form_type} lead: {project_type} — {city}` · Cuerpo: todos los campos + página de origen + UTM (source, medium, campaign) + fecha y hora.

### 5.4 Aviso de cookies
We use cookies to understand how visitors use our site and to improve it. You can accept all cookies or choose which ones to allow. `Accept all` · `Settings` · link Privacy Policy.

### 5.5 Página 404
**H1: This page got painted over.** Texto: The page you are looking for moved or no longer exists. Try one of these: Residential Painting · Commercial Painting · Epoxy Floors · Free Estimate. Botón: **Go to the homepage**

### 5.6 Open Graph
- Título por defecto: `AM PRO Painting | Riverside County Painting Contractor`
- Descripción: `Family-owned, licensed painters in Perris, CA. Homes, properties and epoxy floors, painted to a written scope.`
- Imagen: 1200×630 con foto real de proyecto + logo `[PENDIENTE]`

### 5.7 Microcopy de botones
Get a Free Estimate · Call (951) 564-9466 · Request a Site Walk · Get Our Vendor Packet · Tell Us About Your Floor · Book a Free Color Consultation · See all projects → · Explore residential painting → · Explore commercial painting →

### 5.8 Privacy Policy (borrador; lo revisa quien lleve lo legal en 828)
**Privacy Policy** — Last updated: {fecha}. {Nombre legal} ("AM PRO Painting," "we") operates ampropaintinginc.com. **What we collect:** information you give us in forms, the chatbot or by phone (name, phone, email, city, project details and photos), and basic usage data collected through cookies and Google Analytics. **How we use it:** to respond to your request, schedule visits, prepare estimates, provide our services and improve our website. **What we do not do:** we do not sell your personal information. **Sharing:** with service providers that help us run the site and communications (for example, email delivery and analytics), only for those purposes. **Your California rights:** you may request access to or deletion of your personal information by emailing {correo} or calling (951) 564-9466. **Cookies:** you can manage cookies in Cookie Settings at the bottom of any page. **reCAPTCHA:** this site uses Google reCAPTCHA; Google's Privacy Policy and Terms apply. **Contact:** {nombre legal}, 916 Regency St., Perris, CA 92571.

### 5.9 Terms (borrador corto)
**Terms of Use** — The content on this site is for general information. Estimates, scope, pricing and warranty terms apply only as written in a signed proposal or contract. Photos show work by AM PRO Painting unless noted. Contractor license: California CSLB #1073940; you can verify it at cslb.ca.gov. Questions: {correo}. Governing law: California.

### 5.10 Artículos del blog (`/blog/`) — 600–900 palabras cada uno; aquí va el esquema y el primer párrafo final
**Artículo 1 — `/blog/how-to-read-a-painting-estimate/`** · Título: **How to Read a Painting Estimate (and What It Should Include)** · Para: dueño de casa (miedo a cambios ocultos). · Primer párrafo: Two painting estimates can look nothing alike, even for the same house. One lists every room, repair and product. The other is a single number. Here is what a complete estimate should tell you before you sign, and the questions to ask when something is missing. · H2: Areas and surfaces · Prep and repairs · Products, colors and sheen · What is not included · How changes are approved · License, insurance and warranty · Checklist descargable.
**Artículo 2 — `/blog/exterior-paint-inland-empire-sun/`** · Título: **Why Exterior Paint Fails in the Inland Empire Sun (and How Prep Prevents It)** · Primer párrafo: Peeling, fading and chalky walls are common on Riverside County homes, and the cause is usually not the paint itself. Heat, sun and skipped prep do most of the damage. · H2: Signs your exterior needs paint · Why prep matters more than the brand · Stucco cracks and wood rot · Best time of year to paint outside here · Questions to ask your painter.
**Artículo 3 — `/blog/apartment-turn-painting-checklist/`** · Título: **Apartment Turn Painting: A Checklist for Property Managers** · Para: PM. · Primer párrafo: A turn has one deadline that matters: the next move-in. This checklist covers what to send your painter before the unit is released, so the unit comes back ready, matched and signed off. · H2: What to send with the work order · Standard colors and sheens on file · Access and keys · Punch list and sign-off · When to repaint vs. touch up. · (Puede citar: "Riverside County authorized 3,298 multifamily units in 2025, up from 1,582 in 2024" — fuente: U.S. Census Bureau Building Permits Survey, vía reporte de Manuel, lámina 10.)
**Artículo 4 — `/blog/epoxy-garage-floor-flake-vs-metallic/`** · Título: **Flake, Quartz, Metallic or Solid Color: Choosing an Epoxy Garage Floor** · Primer párrafo: Epoxy floors come in four main systems, and each one fits a different garage. The right choice depends on how you use the space, the condition of your concrete and the look you want. · H2: Flake · Quartz · Metallic · Solid color · Why concrete prep decides how long it lasts · Questions to ask before you hire. (Sin años de duración.)
Cada artículo: autor "Antonio Martínez, AM PRO Painting" (E-E-A-T), fecha, foto real, CTA al final, enlaces internos a la página del servicio.

---

## 6. Tono y lo que se evita
**Voz:** profesional, directa, segura y cercana. Frases cortas. Habla de lo que el cliente recibe, no de adjetivos. Promesa de marca: **calidad y confiabilidad** (branding). El cliente quiere que la gente se sienta "segura y con confianza de lo que está comprando y pagando".
**Sí:** hechos concretos (qué se protege, qué se repara, qué se entrega), procesos con pasos, "written", "scope", "sign-off", "handoff", nombres de ciudades reales.
**No:**
- "Best painters in…", "#1", "top-rated", "5-star" escrito a mano, "affordable prices" (el sitio actual lo usa; no ayuda al segmento comercial).
- "100% satisfaction guarantee", "most extensive warranty", "projects start in days, not weeks" (sin respaldo).
- "Over a decade of experience" sin número confirmado; nunca sumar años del equipo.
- Que parezca que "solo van tras el dinero" (miedo del cliente, branding): nada de urgencias falsas ni descuentos por tiempo limitado.
- Imágenes de brochas, rodillos, cubetas, salpicaduras o brochazos (pedido del cliente).
- Stock de gente sonriendo con rodillo. Stock de casas de otro estado.
- Mezclar residencial y comercial en el mismo párrafo: cada comprador tiene su página.

---

## 7. Fotos (para Angel, Susana y José)
Prioridad (el reporte pide "process proof", no solo el acabado):
1. **Hero del Home:** exterior terminado de una casa de dos pisos en Riverside County, luz de tarde, horizontal 2400×1400, sin gente.
2. **Protección:** sala con muebles cubiertos y piso protegido; ventanas y plantas enmascaradas en un exterior.
3. **Preparación:** parche de drywall con textura, grieta de stucco antes/después, fascia con wood rot reemplazada.
4. **Equipo:** Antonio y Brenda; cuadrilla con uniforme frente a un trabajo terminado (si los uniformes cambian con el branding, esperar a los nuevos). Sin herramientas en primer plano.
5. **Comercial:** 3–5 casos con permiso: edificio de departamentos, área común, local comercial; fotos de antes, durante (con señalización/acceso controlado) y después.
6. **Epóxico:** un piso por sistema (flake, quartz, metallic, solid), foto cenital y a ras de piso.
7. **Antes/después** (mínimo 3 pares, mismo encuadre) para el deslizador del Home.
Formato: WebP, máx. 250 KB (hero máx. 350 KB), nombres descriptivos (`exterior-repaint-menifee-stucco.webp`), alt según cada página. Nada de IA ni stock en proyectos. Stock solo como fondo neutro (concreto, pared lisa) si falta algo.

---

## 8. Identidad visual — PROVISIONAL (el branding nuevo de 828 manda)

> **Importante para Dani:** AM PRO **va a cambiar de colores y de logo** con el branding nuevo de 828. Los colores actuales (verde y naranja de los uniformes) **no** son la paleta del sitio. Aquí hay **5 propuestas + una neutra (N)** para que escojas una mientras llega el branding, y el tema se arma con **tokens semánticos** (`brand`, `action`, `surface`, etc.) para que, cuando llegue el manual de marca, cambiar de paleta sea editar **un solo bloque** `@theme` sin tocar plantillas. **Nunca escribas un hex directo en una plantilla ni en una clase de Tailwind** (`bg-[#1B2430]` no; `bg-brand` sí).

### Concepto: "Scope sheet" (no depende del color)
Una empresa que trabaja por escrito. El sitio se ve ordenado como un documento bien hecho: líneas finas, etiquetas pequeñas en mayúsculas, números de paso, palomitas, hoja de alcance. El motivo gráfico son **muestras de color (paint chips)**: tarjetas verticales con una franja de color arriba. Nada de brochas, rodillos ni salpicaduras (pedido del cliente). Esto se mantiene con cualquier paleta.

### Logo
`[PENDIENTE: branding nuevo de 828]`. En los mockups hay un wordmark de texto "AM PRO / PAINTING" con un cuadro de color `action` como acento: es solo un placeholder. No usar el logo grafiti actual.

### Cómo ver las propuestas
- `paletas-propuestas.jpg`: las 5 paletas aplicadas al hero y a una sección de los dos mockups.
- En los HTML de los mockups hay un **selector de paleta** abajo a la izquierda (A–E). También se puede abrir con `?p=c` al final de la URL. El selector es solo del mockup; no va en el tema.
- Los PNG de los mockups están con la paleta **B** solo para tener una base; no es la elegida.
- **N · Neutro (antes del branding):** grises y negro (`brand #24282B`, `brand-2 #50575C`, `action #111416` con texto blanco, `surface #F2F2F0`, `tint #D9DBDC`, `muted #5F6569`, `line #D8D9D6`). Sirve para montar la estructura sin que nadie se enamore de un color; cuando llega el branding se cambian los valores.

### Las 5 paletas (contraste revisado, WCAG 2.1 AA)
| Token | A · Uniforme evolucionado | B · Graphite & Cobalt | C · Navy & Brass | D · Clay & Charcoal | E · Deep Teal & Sun |
|---|---|---|---|---|---|
| `brand` (bandas oscuras, footer de sección) | `#0F3D2E` | `#1B2430` | `#14263D` | `#2B2522` | `#0E3B43` |
| `brand-2` (chips, íconos, links) | `#1E6B47` | `#33455E` | `#2C4A6B` | `#6B4A3A` | `#1F6F78` |
| `action` (botón principal, acentos) | `#E2611B` | `#2F5BEA` | `#D9A441` | `#C2502F` | `#F2B705` |
| `on-action` (texto sobre el botón) | `#111614` | `#FFFFFF` | `#10151C` | `#FFFFFF` | `#0E1A1C` |
| `action-deep` (links de acción sobre claro) | `#B4470F` | `#2448C2` | `#8A6116` | `#A3402B` | `#8C6A00` |
| `ink` (texto, footer) | `#111614` | `#0E1116` | `#10151C` | `#1A1614` | `#0E1A1C` |
| `surface` (fondo general) | `#F5F3EE` | `#F4F5F7` | `#F7F4EE` | `#F6F1EA` | `#F3F6F5` |
| `tint` (texto claro sobre `brand`) | `#CFE3D6` | `#D6DEF0` | `#D9E2EC` | `#EAD9CC` | `#CFE5E3` |
| `muted` (texto secundario) | `#5A635E` | `#59616E` | `#5B6470` | `#6A5F58` | `#55625F` |
| `line` (bordes) | `#DAD6CC` | `#D9DDE3` | `#DED8CC` | `#E2D8CC` | `#D5DEDC` |
| **Texto del botón / botón** | 5.2:1 | 5.5:1 | 8.2:1 | 4.7:1 | 9.8:1 |
| **Blanco sobre `brand`** | 12.2:1 | 15.7:1 | 15.3:1 | 15.1:1 | 12.2:1 |
| **`action-deep` sobre `surface`** | 4.9:1 | 6.9:1 | 5.0:1 | 5.6:1 | 4.6:1 |
| **Sensación** | Continuidad con los uniformes actuales, más sobria | Corporativo y tecnológico; el que más se aleja del rubro "pintor" | Constructora seria, premium, confianza para HOAs y property managers | Cálido, artesanal, de "casa terminada"; arcilla y carbón | Fresco y visible; teal profundo con amarillo de señal |

**Recomendación de 828:** **C · Navy & Brass** o **B · Graphite & Cobalt**. Son las que mejor sostienen la ambición comercial del cliente (property managers, HOAs, GCs); se ven como empresa establecida sin parecer "pintor de brocha". **A** solo si el branding nuevo decide conservar los colores de los uniformes. Si el branding llega antes de que Dani empiece, se usa la paleta del manual y estas 5 se descartan.

### Tailwind v4 (pega solo el bloque de la paleta elegida; aquí con B)
```css
@import "tailwindcss";
@theme {
  /* Paleta B · Graphite & Cobalt — PROVISIONAL hasta el manual de marca */
  --color-brand: #1B2430;
  --color-brand-2: #33455E;
  --color-action: #2F5BEA;
  --color-on-action: #FFFFFF;
  --color-action-deep: #2448C2;
  --color-ink: #0E1116;
  --color-surface: #F4F5F7;
  --color-tint: #D6DEF0;
  --color-muted: #59616E;
  --color-line: #D9DDE3;
  --font-display: "Bricolage Grotesque", system-ui, sans-serif;
  --font-sans: "Figtree", system-ui, sans-serif;
  --radius-chip: 6px;
  --ease-out: cubic-bezier(.2,.7,.2,1);
}
```
Para cambiar a otra paleta: reemplaza los 10 valores `--color-*` con la columna de la tabla. Para el branding final: los 10 valores del manual, mismos nombres. `motion.css` ya usa `var(--action)` y `var(--on-action)`, así que las animaciones toman el color solo.

### Tipografía (Google Fonts, libres; también provisional)
- **Bricolage Grotesque** 700/800 para títulos, tracking −0.02em. Distinta a la de los sitios anteriores de 828.
- **Figtree** 400/500/600 para texto y botones.
- Etiquetas: Figtree 600, 12 px, mayúsculas, tracking 0.14em.
- Si el manual de marca trae otras fuentes, se cambian en `--font-display` y `--font-sans`.

### Estilo de componentes
- Botones rectos con radio 6 px, altura 52 px; principal `bg-action text-on-action`; secundario borde `ink` 1.5 px. Al presionar se hunde 2 px.
- Tarjetas: fondo blanco, borde `line` 1 px, sin sombras grandes; los chips de camino tienen franja de color de 64 px arriba (`brand`, `brand-2`, `ink`, `action`).
- Listas con palomita en cuadro `brand-2` (como casilla marcada en un documento).
- Secciones con etiqueta numerada arriba del H2 (`01 — How we work`).
- Fotos con esquinas de 6 px y, en el hero del v1, la hoja de alcance encimada.
- Las texturas de las muestras de epóxico son de ejemplo; en el sitio van fotos reales.

### 8b. Animaciones (ya funcionan en los mockups HTML)
**Dónde están:** abre `mockup-home-v1.html`, `mockup-home-v2.html` o `mockup-home-v3.html` en Chrome (con el selector de paleta A–E abajo a la izquierda, solo del mockup) y baja por la página: todo lo de esta tabla ya se mueve ahí. El código está separado en `motion/motion.css` y `motion/motion.js` (CSS + JavaScript simple, sin librerías, ~8 KB). Los tres mockups usan los mismos archivos (las del v3 solo corren en páginas con `<body class="v3">`).

**Cómo las pasa al tema:**
1. Copia `motion/motion.css` y `motion/motion.js` al tema (`assets/css/` y `assets/js/`) y cárgalos con el snippet de `motion/enqueue-snippet.php` (el JS en el footer, con `defer`).
2. A Claude Code: "Integra `motion.css` y `motion.js` en el tema. Las clases que usan (`.hero-copy`, `.wet`, `.scope`, `.tick`, `.chips`, `.chip`, `.band`, `.steps`/`.vsteps`, `.step`, `.num`, `.fill`/`.vfill`, `.ba`, `.swatches`, `.sw`, `.btn`, `.arr`, `.nav`, `.chat`, `.door-l`/`.door-r`, `[data-tabs]`, y en v3: `body.v3`, `.qs`, `.opt`, `.marq .track`, `#revreel`/`#projreel` con `[data-reel]`/`[data-reel2]`, `#stage .frame`, `.s3[data-i]`, `#progi`, `.row[data-c][data-img]`, `#filters`, `#peek`, `#report .ri`, `.bafull`, `.sys[data-s]`, `#disc .tx`, y las de la lista `groups` de motion.js) deben existir con esos nombres en las plantillas, o ajusta los selectores."
3. Si un selector cambia de nombre, la animación de ese bloque deja de funcionar sin error: revisar cada sección al final.

**Cómo se ajustan:** duraciones y retrasos en `motion.css` (ej. `.7s`, `.9s`); escalonado en `motion.js` (los números de la lista `groups`, en milisegundos, y los `0.09`, `0.22`, `300` de chips, palomitas y pasos). Curvas en dos variables: `--ease-out` (suave) y `--ease-pop` (rebote). Basta pedirlo en palabras: "que las palomitas se marquen más despacio", "quita la pista del antes/después".

| # | Dónde | Qué hace | Valores |
|---|---|---|---|
| 1 | Hero (texto) | Etiqueta, título, texto y botones suben en cascada al cargar | 0.7 s, 90 ms entre cada uno |
| 2 | H1 "written scope." | Barra de color `action` que "pinta" de izquierda a derecha debajo de las palabras (detalle de marca) | 0.9 s, empieza a los 0.65 s |
| 3 | Hoja de alcance (v1 hero) | La tarjeta entra subiendo con un giro leve; las 4 palomitas se marcan una por una | 0.8 s; 220 ms entre palomitas |
| 4 | Chips de camino (v1) | Suben en abanico (cada uno con un giro distinto); al pasar el mouse se levantan 6 px y la franja de color crece de 64 a 84 px | 0.6 s, 90 ms entre chips |
| 5 | Secciones al hacer scroll | Cada bloque aparece subiendo 24 px al entrar en pantalla (reseñas, tira de confianza, caminos, proyectos, marcas, ciudades, FAQ, CTA) | 0.6 s, escalonado 35–140 ms |
| 6 | Cómo trabajamos | La línea se llena con el color `action` y cada número se enciende en orden (horizontal en v1 escritorio, vertical en v2 y en móvil) | línea 1.6 s; 300 ms entre pasos |
| 7 | Antes/después | Deslizador arrastrable (mouse y dedo). La primera vez que entra en pantalla el divisor se asoma solo para enseñar que se mueve | pista 1.6 s, una sola vez |
| 8 | Muestras de epóxico | La muestra con el mouse se ensancha y las demás se oscurecen un poco | 0.5 s |
| 9 | Botones | Sombra al pasar el mouse, la flecha se corre 4 px; al dar clic se hunde 2 px | 0.15–0.25 s |
| 10 | Navbar | Se queda fija y se encoge al bajar 80 px | 0.3 s |
| 11 | Botón del chatbot | Pulsa dos veces a los 4 s | 1.2 s |
| 12 | Hero v2 (dos puertas) | Las dos mitades entran desde los lados; al pasar el mouse la puerta activa se ensancha | 0.8 s; 0.5 s |
| 13 | Hoja de alcance v2 | Pestañas "For homes / For properties" que cambian el contenido con fundido | 0.35 s |
| 14 | v3 · H1 | Cada línea del título sube desde detrás de una máscara | 0.9 s, 120 ms entre líneas |
| 15 | v3 · Iniciador de cotización | Entra desde la derecha; al elegir una opción se marca y la barra de pasos avanza | 0.8 s; barra 0.5 s |
| 16 | v3 · Marquee de ciudades | Las ciudades corren de lado sin fin; se pausa con el mouse | 40 s por vuelta |
| 17 | v3 · Pin del mapa | Un anillo pulsa alrededor de "Perris" | 2.4 s, infinito |
| 18 | v3 · Footer | El wordmark gigante sube al entrar en pantalla | 0.6 s, 60 px |
| 19 | v3 · Reporte de cierre | Los 6 renglones se palomean uno por uno y después la firma se "escribe" de izquierda a derecha | 260 ms entre renglones; firma 1.4 s |
| 20 | v3 · Servicios | Al pasar el mouse por un renglón aparece una foto que sigue al cursor con suavizado; el título se corre 14 px y la flecha gira | seguimiento 0.18; 0.35 s |
| 21 | v3 · Navbar | Transparente sobre el hero; al bajar 40 px se vuelve blanca con desenfoque | 0.3 s |
| 22 | v3 · Filtros de servicios | All / Homes / Properties / Floors muestran solo los renglones de ese tipo | instantáneo |
| 23 | v3 · Carretes (reseñas y proyectos) | Scroll horizontal con imán (scroll-snap), flechas y arrastre con mouse; en móvil se desliza con el dedo | smooth |
| 24 | v3 · Historia fija | Mientras bajas por los 5 pasos, la foto fija cambia con fundido y zoom leve, y la barra de progreso crece | 0.6 s fundido, 0.9 s zoom |
| 25 | v3 · Proyectos | La foto hace zoom 3% al pasar el mouse | 0.5 s |
| 26 | v3 · Epóxico | Elegir (o pasar el mouse por) un sistema gira la muestra circular y cambia la textura | 1.2 s |
| 27 | v3 · FAQ | Acordeón nativo (`<details>`); el "+" gira a "×" | 0.3 s |

**Reglas:** con "Reducir movimiento" activado (`prefers-reduced-motion`) todo se apaga y el contenido se ve completo (ya está en el CSS). La foto del hero **no** se anima al cargar (LCP < 2.5 s). Ninguna animación bloquea el clic de "Free Estimate" ni del teléfono. Probar en un iPhone real.

---

## 9. GA4 y conversiones (Carlos configura; Dani solo pega IDs)
- `[PENDIENTE: ID de GTM / GA4]` — Carlos lo da; Dani lo pega en el tema (header). No configurar eventos por su cuenta.
- Eventos que Carlos va a necesitar (Dani deja los atributos `data-` listos):
  - `click_call` en todo `tel:` → `data-track="call" data-location="topbar|nav|hero|mbar|footer|cta"`
  - `generate_lead` en el envío exitoso de cada formulario → `data-form="estimate|floor|sitewalk|vendor|chat"` y el `project_type`
  - `path_select` en los chips/puertas → `data-path="home|property|business|epoxy"`
  - `click_email`, `click_directions`
- Campos ocultos en todos los formularios: `utm_source`, `utm_medium`, `utm_campaign`, `gclid`, página de origen. El reporte (lámina 29) pide medir por fuente, servicio y zona: el campo `city` y `project_type` son obligatorios.
- Separar leads residenciales y comerciales desde el primer día (reporte, lámina 26: "keep commercial outreach, residential inbound and referral performance in separate cohorts").

## 10. Schema (JSON-LD) — en el Home y en Contact
```json
{
  "@context": "https://schema.org",
  "@type": "HousePainter",
  "@id": "https://www.ampropaintinginc.com/#business",
  "name": "AM PRO Painting",
  "legalName": "[CONFIRMAR nombre legal]",
  "url": "https://www.ampropaintinginc.com/",
  "telephone": "+1-951-564-9466",
  "email": "[CONFIRMAR correo]",
  "foundingDate": "2020",
  "image": "[URL foto real]",
  "logo": "[URL logo]",
  "address": {"@type": "PostalAddress","streetAddress": "916 Regency St.","addressLocality": "Perris","addressRegion": "CA","postalCode": "92571","addressCountry": "US"},
  "areaServed": [
    {"@type": "AdministrativeArea","name": "Riverside County, CA"},
    {"@type": "City","name": "Perris"},{"@type": "City","name": "Menifee"},{"@type": "City","name": "Moreno Valley"},
    {"@type": "City","name": "Riverside"},{"@type": "City","name": "Temecula"},{"@type": "City","name": "Hemet"},
    {"@type": "City","name": "Corona"},{"@type": "City","name": "Lake Elsinore"},{"@type": "City","name": "San Jacinto"},
    {"@type": "City","name": "Wildomar"},{"@type": "City","name": "Canyon Lake"}
  ],
  "hasCredential": {"@type": "EducationalOccupationalCredential","credentialCategory": "California Contractor License","identifier": "1073940","recognizedBy": {"@type": "Organization","name": "Contractors State License Board"}},
  "knowsLanguage": ["en","es"],
  "openingHoursSpecification": "[PENDIENTE]",
  "sameAs": ["https://www.facebook.com/ampropaintinginc","https://www.instagram.com/am_pro_painting/","https://www.yelp.com/biz/am-pro-painting-perris","[Google Business Profile]"],
  "makesOffer": [
    {"@type": "Offer","itemOffered": {"@type": "Service","name": "Interior Painting"}},
    {"@type": "Offer","itemOffered": {"@type": "Service","name": "Exterior Painting"}},
    {"@type": "Offer","itemOffered": {"@type": "Service","name": "Commercial Painting"}},
    {"@type": "Offer","itemOffered": {"@type": "Service","name": "Apartment Turnover Painting"}},
    {"@type": "Offer","itemOffered": {"@type": "Service","name": "Epoxy Floor Coating"}}
  ]
}
```
- **Sin `aggregateRating`** escrito a mano (Google lo penaliza si no sale de reseñas en el propio sitio).
- Si la oficina no recibe clientes, se deja `address` (Google lo acepta para negocios de área de servicio) pero en Google Business Profile se oculta la dirección.
- Cada página de servicio: `Service` con `provider` → `@id` de arriba y `areaServed`. FAQ: `FAQPage`. Artículos: `Article` con `author` Antonio Martínez. Breadcrumbs: `BreadcrumbList`.

## 11. SEO

### 11.1 On-page (Dani)
- Meta title y description de cada página están en la sección 4 (títulos ≤ 60 caracteres, descripciones ≤ 155). Instalar Rank Math (o Yoast) y pegarlos.
- Un solo H1 por página (el de este brief). H2 en el orden del brief.
- URLs exactas de la sección 3. Breadcrumbs en todas menos el Home.
- Enlaces internos: cada servicio enlaza a su hub, a 1 proyecto, a Free Estimate y a 2 ciudades; cada ciudad enlaza a los 3 servicios principales.
- **Keywords por página:** están en cada página. **Volumen:** no lo tengo verificado; antes de lanzar, Carlos o quien lleve SEO en 828 saca el volumen mensual de cada una en Google Keyword Planner (Riverside County) y se ajusta el orden. No inventar volúmenes. `[PENDIENTE]`

### 11.2 Técnico (Dani)
- Migración desde Wix: redirecciones 301 de la sección 3 el mismo día del cambio de DNS; probar cada URL vieja.
- `sitemap.xml` (Rank Math), `robots.txt`, canonical en todas, `noindex` en Thank You, Privacy, Terms.
- WebP, `loading="lazy"` en todo menos la foto del hero (`fetchpriority="high"`). LCP < 2.5 s, CLS < 0.1, INP < 200 ms en móvil.
- HTTPS, sin contenido mixto. "Disuadir a los motores de búsqueda" desactivado en producción.
- `hreflang` en-US / es-US entre Home y `/es/`.
- Dar de alta Search Console y enviar el sitemap (Carlos o Dani, con el correo de 828).

### 11.3 Local (828)
- **Google Business Profile:** confirmar si existe (el sitio actual solo liga Yelp). Categoría principal "Painter"; secundarias "Commercial painter" `[si aplica]`, "Contractor", "Epoxy flooring contractor" `[si aplica]`. Servicios con los nombres del sitio. Fotos reales cada semana (reporte lámina 25: "service/picture updates that reflect actual work").
- NAP idéntico en sitio, GBP, Yelp, BBB, Facebook, Angi, Houzz, Nextdoor: **AM PRO Painting · 916 Regency St., Perris, CA 92571 · (951) 564-9466**.
- Reseñas: pedir reseña al cierre de cada trabajo con el link directo; contestar todas.
- Directorios: Yelp (ya), BBB (ya), Angi, Houzz, Thumbtack, Nextdoor, Chamber of Commerce de Perris/Menifee `[CONFIRMAR membresías]`. Para el segmento comercial: CAI (Community Associations Institute) capítulo Inland Empire y Apartment Association of Greater Inland Empire `[a evaluar con el cliente; el reporte las sugiere como fuentes de cuentas]`.

### 11.4 Contenido y E-E-A-T
- Antonio como autor visible (About, artículos) con foto. Licencia CSLB con link a la verificación oficial.
- Cada proyecto publicado = una prueba: ciudad, tipo, alcance, restricciones, fotos de proceso (reporte lámina 25).
- Un caso nuevo al mes como mínimo; un artículo al mes (los 4 de 5.10 primero).

### 11.5 AEO / GEO (respuestas de IA)
- FAQ con respuestas de 1–3 frases que se pueden citar tal cual (ya están así en 4.15) + schema FAQPage.
- Cada página de servicio abre con una frase que define qué es y dónde ("AM PRO Painting paints … in Perris and Riverside County").
- Datos consistentes en todos lados (nombre, licencia, ciudades) para que ChatGPT, Gemini y Perplexity no mezclen a "A.M. Pro Painting" con otras empresas. Por eso se unifica el nombre a "AM PRO Painting".
- Artículos que responden preguntas reales ("how to read a painting estimate", "flake vs metallic epoxy").

### 11.6 Imágenes y video
- Nombres y alt descriptivos con ciudad y servicio (sección 7). Nunca "IMG_1234".
- Video corto (30–60 s) de un proyecto con proceso: protección → preparación → resultado. Sirve para GBP, redes y la página de proyecto.

### 11.7 Enlaces (828)
- Proveedores (Dunn-Edwards, Vista Paint tienen localizador de contratistas `[verificar programa]`), BBB, CSLB, directorios de la 11.3, notas locales.

### 11.8 Español
- 10% de los clientes habla español (branding). Una página `/es/` bien hecha (4.21) y "Se habla español" en la barra superior y la FAQ, **solo si alguien atiende en español** `[CONFIRMAR]`. No traducir todo el sitio por ahora.

---

## 12. Números que el sitio puede usar (y nada más)
| Dato | Dónde se usa | Fuente |
|---|---|---|
| CSLB Lic. #1073940 | Barra superior, hero, tira de confianza, footer, schema | CSLB (reporte lámina 03), sitio actual |
| Fundada en 2020 | Hero ("since 2020"), tira de confianza, About, schema | Branding, cuestionario web |
| Licencia desde 2021 | About | Branding (entrevista) |
| 2-year written warranty | Tira de confianza, FAQ #5 | Cuestionario y sitio actual — **solo con términos escritos** `[CONFIRMAR]` |
| (951) 564-9466 / (951) 564-9467 | Todo el sitio | Sitio actual, cuestionario |
| 916 Regency St., Perris, CA 92571 | Barra superior, footer, Contact, schema | Sitio actual, CSLB |
| Distancias desde Perris: Menifee 7, Moreno Valley 9, Hemet 14, Riverside 14, Murrieta 15, Corona 20, Temecula 21 mi | Home (área), Menifee (H1) | Reporte, lámina 16 (línea recta) |
| 4 sistemas epóxicos | Home, Epoxy | Cuestionario, sitio actual |
| 3,298 unidades multifamiliares autorizadas en Riverside County en 2025 (1,582 en 2024) | Solo artículo 3 del blog, con fuente | Census Building Permits vía reporte, lámina 10 |
| [CONFIRMAR: X] años de Antonio pintando | About | Pendiente del cliente |

**Prohibido:** número de proyectos, clientes, reseñas o estrellas escritos a mano; "over a decade" sin número; "10+ years" de vida del epóxico; "in days, not weeks"; porcentajes o cifras de la industria fuera del artículo 3.
