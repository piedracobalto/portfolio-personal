# 04 · Identidad visual y sistema de diseño

## Concepto: **editorial técnico en modo oscuro**
Una revista impresa, no una landing de template — pero impresa en tinta: **todo el sitio es oscuro** (`ink` `#16151A`) con texto papel (`paper` `#F7F5F1`), tipografía con carácter y **el color como territorio**: cada disciplina reclama su acento en fondos teñidos, bordes, kickers, iconos y barridas. La Home es la puerta de entrada: pantalla oscura con **solo tres baldosas**, una por sección. Cada disciplina tiene además **su propia voz, su propia tipografía y su propio "Sobre mí"**: no hay una biografía general que intente cubrir tres oficios distintos.

Referencias de tono: MIT Press / Stripe docs / portadas de ECM en dark mode. Nada de gradientes, glassmorphism ni cards-shadow genéricas.

## Paleta

### Neutros (base oscura del sitio)
| token | valor | uso |
|---|---|---|
| `--ink` | `#16151A` | fondo base de Home, landings, header y footer |
| `--paper` | `#F7F5F1` | texto principal, títulos e iconos sobre oscuro |
| `--ink-soft` | `#4A4854` | reservado (admin/impresión); en oscuro se usa `paper/60–70` |
| `--line` | `#E2DFD8` | reservado; en oscuro los filetes son `white/10` o el acento |

### Acentos por sección
| sección | token | hex | `--accent-text` (58% acento + blanco) | rol |
|---|---|---|---|---|
| Música / producción | `--accent-music` | **`#C2410C`** (naranja quemado) | naranja claro | fondos tintados, bordes, iconos, kickers, barridas |
| Desarrollo | `--accent-dev` | **`#6D28D9`** (violeta profundo) | violeta claro | ídem |
| Ciencia Política | `--accent-politics` | **`#1D4ED8`** (azul editorial) | azul claro | ídem |

Regla del acento: **máximo 1 color por página** (el de la sección). Sobre fondo oscuro el acento puro nunca se usa como texto chico: para kickers, links e iconos va `--accent-text` (contraste AA), mientras que el acento puro se reserva para superficies teñidas (`surface-tinted` = 14% acento sobre `ink`; `surface-tinted-soft` = 7%), bordes, barridas y fondos plenos (baldosas de la Home en hover). La Home es la excepción donde los tres colores conviven como selector. **Excepción puntual en Ciencia Política:** la mesa redonda en rosca usa seis colores propios para las personas (`--color-politics-party-1..6`: crema `#f7f5f1`, ámbar `#f5b45c`, rosa `#ef7d8e`, lavanda `#b49bfa`, aqua `#5ad6c4` y celeste `#6fb5f2`) sobre el azul de la sección; el resto de la página mantiene el acento único.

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

Composición del bloque "Sobre mí" en la landing de sección (`#sobre-mi`), sobre fondo oscuro teñido con el acento:
1. Banda `surface-tinted` (14% del acento sobre `ink`) con borde inferior `white/10`. Kicker de la sección en `--accent-text` + `headline` en la tipografía de la disciplina (H1 de la página) en color papel.
2. Columna izquierda: `summary` en `paper/70` + foto 4:5 (si existe). Columna derecha: "Sobre mí" en `paper/45`; átomos como filas apiladas — kicker en `--accent-text`, título opcional en la tipografía de la sección, body Markdown en prosa clara (`paper/72`), separados por filete `white/10`.
3. Los átomos no se encierran en cards: se leen como un índice anotado. El admin puede reordenarlos y editarlos sin tocar diseño.

## Landings de sección (fondo oscuro, color y tipografía de la disciplina)

- **Fondo:** todo `bg-ink`; el color de la sección aparece en la banda "Sobre mí" (`surface-tinted`), en el footer (`surface-tinted-soft`), en bordes/filetes, kickers (`--accent-text`), iconos y barridas.
- **Header:** marca `Pedro Cuomo Ghio` como texto plano (en la tipografía de la sección), **sin enlace al Home**. La navegación superior muestra **solo las subsecciones de la sección actual**: `Inicio` + subsecciones (Música: Canciones · Producción · Plugins; Desarrollo: Web · Herramientas · Arquitectura · Automatización · Asistente; Ciencia Política: Informes · Ensayos · Líneas). El ítem activo va en `--accent-text` con subrayado; nunca se enlazan las otras secciones desde una landing.
- **Índice de obras:** sobre `ink`, filas con filete `white/10`, tipo en `--accent-text`, título en papel, resumen en `paper/65`, hover sutil `white/[0.025]`. En las páginas de subsección la cabecera teñida lleva solo el kicker de la sección y el nombre de la subsección (H1), **sin contador de publicados**, y la lista se filtra por `kind` (en política, `/informes` y `/ensayos` listan `writings`; `/lineas` lista proyectos `research_line`).
- **Footer por sección:** `surface-tinted-soft`, **solo sobre el tópico de la sección actual** (nada de copy general de las tres): kicker `Contacto · <Sección>`, titular, texto de contacto y bajada propios de cada disciplina desde `config/sections.php` → `sections.*.footer` (Música: "Hablemos de música."; Desarrollo: "Hablemos de software."; Ciencia Política: "Hablemos de política."; en Música el titular va en itálica). Debajo, siempre el crédito exacto: `2026 · Hecho por Pedro Cuomo Ghio · GitHub` (enlace a `github.com/piedracobalto/portfolio-personal`). Las subsecciones heredan el footer de su sección.

### Layout propio por disciplina (no es la misma plantilla recoloreada)

| Sección | Héroe "Sobre mí" | Átomos del perfil | Índice de obras | Detalles extra |
|---|---|---|---|---|
| **Música** | `music-hero`: **paleta cálida y más luminosa** (fondo terracota `color-mix(#fb923c 25%, #3b1509)`, texto crema `#fff1e6`, ámbar `#ffb26b`), halo naranja en desktop, **vinilo SVG gigante girando** (`music-spin`, 46 s), H1 enorme en Instrument Serif crema, **waveform viva** (barras ondulando), **cadena de producción** (`.music-chain`: Grabación · Edición · Mezcla · Masterización en grilla 2×2 con número itálico, título serif y descripción) y panel translúcido con los bloques | Panel derecho con los 3 primeros bloques (`01`, `02`, `03` en Instrument Serif itálica ámbar); el resto (Formación y Docencia) va en la columna izquierda bajo la cadena de producción, dentro de otra card `.music-hero__panel` en grilla de 2 columnas y sin numeración | **Repertorio** sobre **papel crema cálido `#f4e3d2`** (`music-works`): texto espresso `#2b140a`, acentos `#c2410c` / `#9a3412`; índice itálico, título italic, waveform naranja que **vibra al hover** y filas con tinte naranja al hover | Fondo de página cálido `#1b120d`, header `#1b120d`, footer terracota más claro; waveform viva bajo el título y en cabecera de subsección; sin badges ni “Lado A/B” |
| **Desarrollo** | `dev-terminal`: ventana de terminal real (`x-terminal-bar` con puntos, ruta `~/desarrollo/sobre-mi.md`, `UTF-8 · LF`), H1 con prompt `$`, y **conexión de red animada** (`.dev-net`: línea `$ ping portfolio.dev_` con cursor, `conectado · 12 ms`, nodo cliente → nodo servidor con línea punteada, 4 paquetes viajando en loop y anillo de ping en el servidor; etiquetas cliente · red · servidor) | Panel derecho con el resto de los bloques numerados `[01]`, `[02]`… en mono + títulos con `>`; **Experiencia y Stack** van en la columna izquierda bajo la conexión de red, sin numeración (`.profile-blocks--plain`) | **Proyectos**: `// Proyectos`, tag `[kind]` (ej. `[web_app]`), título con `→`, hover teñido con el acento | Ventana de terminal también en subsecciones (`~/desarrollo/<sub>/`) |
| **Ciencia Política** | `politics-abstract`: icono de mesa redonda en rosca (seis puntos de colores y acuerdo central), H1 Times bold, bloque "Resumen" con doble filete y **capitular** (drop cap) en el primer carácter, **hemiciclo animado** (`.politics-hemicycle`: 52 escaños en 4 filas que se encienden en secuencia) y **ficha de investigación** (`.politics-dossier`: Objeto · Líneas · Método · Enfoque en grilla 2×2) | Panel derecho con `I.` y `II.` (Formación, Líneas) en Verdana bold sobre kicker; el resto (Docencia y Método) va en la columna izquierda bajo la ficha en grilla 2×2 y sin numerales (`.profile-blocks--plain`) | **Investigaciones y proyectos**: Times bold, etiqueta de tipo en Verdana bold | Doble filete en cabecera de subsecciones; todo Times/Verdana |

- Cada subsección conserva la identidad de su disciplina: Música (cabecera terracota con halo, waveform viva y título itálico crema; el listado de obras va sobre el mismo papel crema `music-works`), Desarrollo (ventana de terminal con ruta), Política (doble filete académico).
- **Música es la sección más creativa y luminosa** sin perder lo profesional: paleta cálida propia (`--music-amber`, `--music-cream`), superficies `surface-tinted`/`surface-tinted-soft` sobrescritas solo bajo `body[data-section='music']`, bloque de obras claro (`music-works` `#f4e3d2` con texto espresso), animaciones suaves (vinilo girando, waveforms vivas, hover cálido) que se detienen con `prefers-reduced-motion`. Sin “Lado A / Lado B”.
- Los tres usan el mismo dato (`Profile` + `ProfileBlock` + obras) pero distinto markup y detalles visuales; no comparten una plantilla plana.
- `x-project-row` tiene tres variantes internas según `Section`; `x-waveform` y `x-terminal-bar` son componentes propios sin librerías.

## Home (puerta de entrada)

La Home es una **experiencia de entrada oscura** (`ink`): primero una intro de carga y después **tres caminos a pantalla completa**, uno por disciplina. Sin hero largo, sin "Sobre mí" general, sin destacados, sin header/footer de navegación.

1. **Intro de carga (solo CSS, ~1,9 s, `aria-hidden` + `pointer-events: none`):**
   - sobre `ink`, `Pedro Cuomo Ghio` centrado en Fraunces con tres barras finas que crecen de izquierda a derecha en naranja, violeta y azul;
   - tres cortinas verticales del color de cada sección suben desde abajo (stagger 70 ms) cubriendo la pantalla;
   - el overlay completo se eleva (`translateY(-100%)`, 580 ms) y revela la Home mientras encabezado y paneles entran con `gate-reveal` (fade + 18 px) en cascada (~1,3 s).
   - Con `prefers-reduced-motion: reduce` el preloader se oculta y los paneles aparecen sin animación.
2. **Encabezado mínimo:** solo `Pedro Cuomo Ghio` en serif, **centrado** (H1). Sin tagline ni otros textos.
3. **Tres caminos (`.gate-paths`):** paneles a altura completa en desktop (`flex` en fila; en mobile se apilan) que llenan el viewport. Cada panel:
   - **fondo oscuro propio del color de su sección** (`color-mix` 36% del acento sobre `#121117`: naranja oscuro, violeta oscuro, azul oscuro) y borde sutil del acento;
   - **hover / focus:** el panel se **expande** (`flex-grow: 1.45`, ~560 ms) y una capa del color pleno **barre de izquierda a derecha** (`scaleX(0→1)`, `transform-origin: left`); icono pasa a papel, flecha se desplaza, motivo se intensifica;
   - **chip de icono** custom (`x-section-icon`) arriba a la izquierda y **flecha `→` en círculo** arriba a la derecha;
   - **motivo gráfico propio de gran escala** detrás: Música → tres ondas de audio SVG que se desplazan; Desarrollo → glifo `>_` gigante en mono; Ciencia Política → glifo `§` gigante en Times;
   - nombre de la sección abajo en **su tipografía característica** con tamaño calibrado por fuente (Música Instrument Serif grande; Desarrollo JetBrains Mono; Ciencia Política Times bold; ajuste 768–1023 px) y `tagline` corta por sección (config `sections.*.tagline`);
   - **contenido revelado al expandir (solo desktop, `≥768px`):** en el espacio libre aparece `.path-panel__reveal` con animación de entrada y stagger — Música: label "Explorar", waveform animada (`panel-wave`, barras con `--i`) y subsecciones en serif itálica; Desarrollo: salida de consola `$ ls ~/desarrollo` con `>` por subsección y cursor parpadeante; Ciencia Política: **mesa redonda en rosca** que se arma en secuencia — anillo (`politics-rosette-in`), seis personas como puntos de colores distintos (`path-panel__rosette-dot` + `politics-party-1..6`, `politics-dot-in` con `--i`) y diamante central de acuerdo (`path-panel__rosette-diamond`, `politics-diamond-in`)— más las subsecciones en mono. Los ítems aparecen con `delay: calc(150ms + --n * 55ms)`. En mobile el reveal se oculta y las baldosas quedan apiladas como antes;
   - colores: Música → naranja `#C2410C`; Desarrollo → violeta `#6D28D9`; Ciencia Política → azul `#1D4ED8`.
4. **Transiciones temáticas al entrar a cada camino** (`#path-transition`, overlay full-screen, JS inline sin dependencias + CSS; se omite con `prefers-reduced-motion` o clic con modificador):
   - **Música (~1,6 s):** fondo óxido oscuro; tres ondas SVG se dibujan de izquierda a derecha (`pathLength=1` + `stroke-dashoffset`), luego aparecen nodos en secuencia y se conectan entre sí con curvas (ondas → conexiones paso a paso). Caption: `Música · ondas · conexiones`.
   - **Desarrollo (~1,1 s):** fondo violeta oscuro; arranque de terminal con líneas escalonadas (`$ abrir ~/desarrollo`, `> cargando proyectos`, `> compilando ideas`, `> listo_`) y barra de progreso.
   - **Ciencia Política (~1,9 s):** fondo azul oscuro; se atraviesan tres arcos/recintos en perspectiva (`Antesala` → `Pasillo` → `Lobby`) que crecen desde el fondo, y en el lobby se arma una **mesa redonda en rosca**: anillo con seis personas (un punto de color distinto por persona, `--i`) y un diamante central que representa el acuerdo (`.scene-politics__rosette-ring` → `.scene-politics__rosette-dot` → `.scene-politics__rosette-diamond`). Caption: `Ciencia Política · recintos · negociación · acuerdo`.
   - Cada escena se desvanece a tinta antes de navegar para empalmar con el fondo oscuro de la landing.
5. Fin. El contenido (perfil, obras, contacto) vive en cada landing.

Los tokens se emiten siempre (`@theme static` en `resources/css/app.css`) porque las vistas los referencian vía `var(--color-accent-*)` en estilos inline. Los tres colores son protagonistas del selector: única excepción a la regla de "acento solo en elementos chicos".

## Página de error (rojo y negro)

- Cualquier error (4xx/5xx) muestra una vista propia **rojo `#ef2b3d` + negro `#09090b`**: panel izquierdo rojo con el código gigante en serif negra, label `Error` y `×`; panel derecho negro con marca, kicker amable (ej. `Nos perdimos`, `No es tu culpa`), titular serif, descripción y una única acción: **Volver al inicio** (sin nav de secciones).
- **Copy pensado para el usuario, no técnico:** sin “HTTP”, “solicitud inválida”, “método no permitido” ni códigos en el texto; títulos como “No encontramos esta página”, “Tu sesión expiró”, “Vas demasiado rápido”, “Algo salió mal de nuestro lado” y explicaciones en segunda persona (“Podés volver al inicio…”, “No fue tu culpa…”).
- HTML + CSS **inline y autocontenido** (`resources/views/errors/page.blade.php`): no depende de Vite, base de datos ni JS, así que funciona incluso si falla la app.
- Cobertura total: vistas explícitas para `401, 402, 403, 404, 419, 429, 500, 503` (pisan las default de Laravel), y fallbacks `4xx.blade.php` / `5xx.blade.php` para cualquier otro código, con título y descripción amables por código (400, 405, 408, 502, 504, genéricos).
- Responsive: en mobile el panel rojo pasa arriba y el contenido abajo; `prefers-reduced-motion` desactiva transiciones.

## Componentes Blade/Livewire núcleo
`x-layouts.gate` (layout oscuro mínimo de la Home) · `x-layouts.public` (layout oscuro de landings) · `x-section-icon` (icono custom por sección: onda de audio / ventana de terminal / mesa redonda en rosca) · `x-waveform` (barras de audio determinísticas a partir de un seed) · `x-terminal-bar` (barra de ventana de terminal para Desarrollo) · `x-site.header` (marca sin enlace + subsecciones de la sección actual) · `x-site.footer` (contacto + redes sociales con logo + crédito con GitHub) · `x-social-icon` (SVG de YouTube, Instagram o X) · `x-kicker` (etiqueta de sección, recibe color) · `x-profile-block` (átomo del "Sobre mí") · `x-project-row` (fila de obra con variante Música / Desarrollo / Política) · `x-video-embed` (YouTube click-to-load con poster) · `x-download-button` (acento de sección, muestra peso/formato) · `x-prose` (tipografía de body Markdown) · `x-figure` (imagen + alt). Héroes por sección en `resources/views/sections/partials/` (`hero-music`, `hero-dev`, `hero-politics`, `subsection-hero`).

## Backoffice (sin Filament)
- Mismo sistema de tokens y tipografía; interfaz sobria de trabajo, sin imitar un panel genérico.
- Navegación agrupada por vertical; el acento de la sección activa marca el contexto (naranja / violeta / azul). Interfaz oscura coherente con el sitio público, con campos y tablas legibles y foco `--accent-text`.
- Formularios con labels visibles, errores inline, foco AA; listas en filas con filete; editor de bloques con orden arriba/abajo; uploads con preview y campo `alt` obligatorio.
- Componentes propios reutilizados en las tres verticales; sin librerías de UI externas.

## Movimiento
Uno solo: `fade + 8px translate` en entrada de secciones (CSS, respeta `prefers-reduced-motion`). Nada de scroll-jacking, parallax ni animaciones de red.

## Estados
- Focus ring = 2px accent de sección (contraste AA validado sobre paper).
- Links en body: underline 1px `--line`, hover underline `--accent` — el acento siempre señala interacción.
