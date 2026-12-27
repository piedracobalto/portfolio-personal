# 04 · Identidad visual y sistema de diseño

## Concepto: **editorial técnico**
Una revista impresa, no una landing de template. Fondo papel, tipografía con carácter, y **el color como territorio**: cada disciplina reclama su acento. La Home es la excepción deliberada: una pantalla oscura (`ink`) con **solo tres botones**, cada uno con el color de su sección, que funcionan como puerta de entrada. Cada disciplina tiene además **su propia voz y su propio "Sobre mí"**: no hay una biografía general que intente cubrir tres oficios distintos.

Referencias de tono: MIT Press / Stripe docs / portadas de ECM. Nada de gradientes, glassmorphism ni cards-shadow genéricas.

## Paleta

### Neutros (base del sitio)
| token | valor | uso |
|---|---|---|
| `--paper` | `#F7F5F1` | fondo general (papel cálido, no blanco puro) |
| `--ink` | `#16151A` | texto, footer, bloques sólidos |
| `--ink-soft` | `#4A4854` | texto secundario |
| `--line` | `#E2DFD8` | filetes, bordes, separadores |

### Acentos por sección (sólidos, desaturados, contraste AA sobre papel)
| sección | token | hex | rol |
|---|---|---|---|
| Música / producción | `--accent-music` | **`#C2410C`** (naranja quemado) | subrayados, kickers, botones, badge de sección |
| Desarrollo | `--accent-dev` | **`#6D28D9`** (violeta profundo) | ídem |
| Ciencia Política | `--accent-politics` | **`#1D4ED8`** (azul editorial) | ídem |

Regla del acento: **máximo 1 color por página**, solo en elementos pequeños (kicker, link hover, filete de 2px, badge, focus ring). Nunca fondos masivos ni hero de color plano. Hover/focus reutilizan el mismo token → coherencia sin saturación. Variante clara (`accent-soft`, 8–12% alpha) solo para chips y fondos de código.

## Tipografía (una identidad por sección)

La tipografía es parte de la identidad de cada disciplina. Se implementa con variables CSS por `data-section` en `resources/css/app.css`: cada sección sobrescribe `--font-serif`, `--font-sans` y `--font-mono`, así los mismos componentes cambian de voz sin duplicarse.

| Sección | Títulos / display | Texto / body | Detalles |
|---|---|---|---|
| **Música** (creativa) | **Instrument Serif** (regular + itálica) | **Instrument Sans** | títulos de bloques en itálica; `font-synthesis-weight: none` para no falsificar negritas |
| **Desarrollo** (consola) | **JetBrains Mono** | **JetBrains Mono** | todo monoespaciado; prefijos `$ ` en el H1, `> ` en títulos de bloques y `// ` en H2 de la landing |
| **Ciencia Política** (académica) | **Times New Roman** (bold) | **Times New Roman** | etiquetas/kickers en **Verdana**; prosa académica |
| **Home** (marca) | **Fraunces** | **Inter** | cada botón usa la tipografía de su sección: Instrument Serif · JetBrains Mono · Times New Roman |

- Base neutra del sitio: *Fraunces* (opsz variable) para display, *Inter* para texto/UI, *JetBrains Mono* para datos y kickers; el admin usa Inter.
- Escala modular 1.25: h1 clamp(2.5→4rem), h2 2rem, body 1.0625rem/1.7, small .875rem, kicker .75rem uppercase tracking widest (el kicker del color de sección es la firma visual).
- Fuentes self-host vía `@fontsource` (subset latin, `font-display: swap`): Fraunces, Inter, JetBrains Mono, Instrument Serif, Instrument Sans. Times New Roman y Verdana son fuentes de sistema con fallbacks (`Liberation Serif` / `DejaVu Sans`).

## Composición y espaciado
- Grid 12 cols, máx `1120px`, gutter 24px; columna lateral de metadatos (año, rol, tag) estilo ficha editorial.
- Ritmo vertical en múltiplos de 8; secciones separadas por filetes hairline + mucho aire, no por cards.
- **Anti-cards**: listas = filas con filete fino (como índice de revista); sin cards con sombra ni bloques repetitivos.
- Imágenes: ratio consistente por tipo (cover 4:3, retrato 4:5, og 1.91:1), sin marcos ni sombras.

## "Sobre mí" por territorio (identidad editorial)

Cada vertical trae su propio perfil desde su base (`profiles.headline` + `summary` + `photo` + `profile_blocks`). La composición es la misma pieza editorial en las tres, pero el **contenido, el tono y el orden de los bloques** son propios de cada oficio:

| Sección | Tono de la voz | Bloques típicos (átomos) | Pieza visual |
|---|---|---|---|
| Música (naranja) | oficio de estudio, proceso, sonido | Trayectoria · Proceso (grabación, mezcla, producción en Reaper) · Gear e instrumentos · Plugins propios | foto de estudio/equipo o still de sesión (4:5) |
| Desarrollo (violeta) | técnica sobria, precisa | Enfoque · Stack (mono) · Herramientas propias · Automatización e IA · Nota: asistente de administración pública como proyecto externo | retrato neutro o captura de arquitectura (4:5) |
| Ciencia Política (azul) | académica, argumentativa | Formación · Líneas de investigación (tecnología, Estado, IA) · Publicaciones · Método (incluye uso declarado de agentes de IA) | retrato o imagen documental (4:5) |

Composición del bloque "Sobre mí" en la landing de sección (`#sobre-mi`):
1. Kicker de la sección (color) + `headline` en serif (H1 de la página).
2. Columna izquierda: `summary` en cuerpo grande + foto 4:5 (si existe). Columna derecha: átomos como filas apiladas — kicker en mono, título opcional en serif, body Markdown en prosa, separados por filete `--line`.
3. Los átomos no se encierran en cards: se leen como un índice anotado. El admin puede reordenarlos y editarlos sin tocar diseño.

## Home (puerta de entrada)

La Home es una **pantalla oscura y mínima** (`ink` `#16151A`). No tiene hero largo, ni "Sobre mí" general, ni destacados, ni header/footer de navegación. Su única función es que el visitante **elija qué sección le interesa**.

1. **Nombre**: `Pedro Cuomo Ghio` en serif, pequeño, arriba de los botones (marca, no titular).
2. **Tres baldosas horizontales en fila**: grilla de 3 columnas en desktop (se apilan en mobile), centrada, cada una con:
   - **fondo oscuro propio del color de su sección** (`color-mix` 36% del acento sobre `#121117`: naranja oscuro, violeta oscuro, azul oscuro) y borde sutil del mismo color;
   - **icono propio en chip redondeado** arriba a la izquierda (chip de 48px con fondo translúcido y borde sutil; icono custom de 32px en tono claro del acento; en hover el chip se oscurece y el icono pasa a papel): Música → onda de audio de 6 barras; Desarrollo → ventana de terminal con tres puntos, prompt y cursor; Ciencia Política → edificio institucional con frontón, punto central, cuatro columnas y basa. Sin numerales;
   - nombre de la sección abajo a la izquierda en **su tipografía característica** (Música en Instrument Serif, Desarrollo en JetBrains Mono, Ciencia Política en Times New Roman) con **tamaño calibrado por fuente** para que las tres se lean con el mismo peso visual y entren en una línea (Música `2rem`, Desarrollo `1.45rem`, Ciencia Política `1.65rem`; ajuste específico entre 768 y 1023px), y flecha `→` abajo a la derecha.
   - **Hover / focus:** una capa del color pleno de la sección **barre de izquierda a derecha** (`scaleX(0→1)` con `transform-origin: left`, ~520 ms, easing suave); el icono pasa a color papel y la flecha se desplaza. Focus ring papel. Toda la baldosa es clickeable.
   - Colores: Música → naranja `#C2410C`; Desarrollo → violeta `#6D28D9`; Ciencia Política → azul `#1D4ED8`.
3. Fin. El contenido (perfil, obras, contacto) vive en cada landing.

Esta pantalla es la única excepción a la regla de "el acento solo en elementos chicos": acá los tres colores son protagonistas del selector. Los tokens se emiten siempre (`@theme static` en `resources/css/app.css`) porque las vistas los referencian vía `var(--color-accent-*)` en estilos inline. `prefers-reduced-motion` desactiva la transición de la barrida.

## Componentes Blade/Livewire núcleo
`x-layouts.gate` (layout oscuro mínimo de la Home) · `x-section-icon` (icono lineal por sección: nota / terminal / edificio) · `x-site.header` (nav con acento contextual) · `x-kicker` (etiqueta de sección, recibe color) · `x-section-profile` ("Sobre mí" de una sección: headline, summary, foto y bloques) · `x-profile-block` (átomo del "Sobre mí") · `x-project-row` (fila de listado editorial) · `x-video-embed` (YouTube click-to-load con poster) · `x-download-button` (acento de sección, muestra peso/formato) · `x-prose` (tipografía de body Markdown) · `x-figure` (imagen + alt).

## Backoffice (sin Filament)
- Mismo sistema de tokens y tipografía; interfaz sobria de trabajo, sin imitar un panel genérico.
- Navegación agrupada por vertical; el acento de la sección activa marca el contexto (naranja / violeta / azul), el resto es papel + tinta.
- Formularios con labels visibles, errores inline, foco AA; listas en filas con filete; editor de bloques con orden arriba/abajo; uploads con preview y campo `alt` obligatorio.
- Componentes propios reutilizados en las tres verticales; sin librerías de UI externas.

## Movimiento
Uno solo: `fade + 8px translate` en entrada de secciones (CSS, respeta `prefers-reduced-motion`). Nada de scroll-jacking, parallax ni animaciones de red.

## Estados
- Focus ring = 2px accent de sección (contraste AA validado sobre paper).
- Links en body: underline 1px `--line`, hover underline `--accent` — el acento siempre señala interacción.
