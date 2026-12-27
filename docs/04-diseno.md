# 04 · Identidad visual y sistema de diseño

## Concepto: **editorial técnico**
Una revista impresa, no una landing de template. Fondo papel, tipografía con carácter, y **el color como territorio**: cada disciplina reclama su acento; Home es neutra y deja hablar a las tres. Cada disciplina tiene además **su propia voz y su propio "Sobre mí"**: no hay una biografía general que intente cubrir tres oficios distintos.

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

## Tipografía (jerarquía primero)
- **Display/serif**: *Fraunces* (opsz variable) o alternativa libre *Spectral* — H1/H2 y pull-quotes. Da el carácter editorial y distingue las tres secciones sin necesidad de más color.
- **Texto/UI**: *Inter* — body, nav, admin.
- **Mono**: *JetBrains Mono* — stack de proyectos dev, datos, números.
- Escala modular 1.25: h1 clamp(2.5→4rem), h2 2rem, body 1.0625rem/1.7, small .875rem, kicker .75rem uppercase tracking widest (el kicker del color de sección es la firma visual).
- Cargar solo las familias necesarias con `font-display: swap` y subsets latin (self-host vía `@fontsource`).

## Composición y espaciado
- Grid 12 cols, máx `1120px`, gutter 24px; columna lateral de metadatos (año, rol, tag) estilo ficha editorial.
- Ritmo vertical en múltiplos de 8; secciones separadas por filetes hairline + mucho aire, no por cards.
- **Anti-cards**: listas = filas con filete fino (como índice de revista); solo los destacados de Home usan bloque visual (cover 4:3 + kicker de color).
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

## Home (wireframe conceptual)

La Home es **neutra y coral**: no tiene "Sobre mí" general ni biografía única. Su función principal es que el visitante **elija qué sección le interesa**.

1. **Hero compacto**: nombre en H1 serif + `home_statement` (una frase editorial corta, guardada en `core.settings`) + ancla "Elegir sección ↓". Sin foto obligatoria.
2. **Tres portales = elección de sección** (`#areas`, "Elegí por dónde entrar"): tres columnas iguales, una por disciplina, separadas por filete vertical y con filete superior de 2px en su color. Cada portal lleva ordinal `01–03`, el nombre de la sección en serif grande (Música y producción · Desarrollo de software · Ciencia Política), su `headline` + `summary` propios, la lista de tipos de contenido y "Entrar →". Todo el portal es clickeable; hover con tinte muy leve del acento. Es el centro de la Home y entra en el primer viewport de escritorio; en mobile las tres se apilan.
3. **Destacados**: 4–6 obras (`is_featured`, máx. 2 por vertical), grid 2 col con cover y kicker de sección.
4. CTA contacto (neutro) + footer con links sociales.

Nada de "conoce más sobre mí" genérico: cada portal lleva a la sección, donde vive su propio "Sobre mí".

## Componentes Blade/Livewire núcleo
`x-site.header` (nav con acento contextual) · `x-kicker` (etiqueta de sección, recibe color) · `x-section-portal` (columna-portal de sección para la Home: nombre, perfil, tipos y entrada) · `x-section-profile` ("Sobre mí" de una sección: headline, summary, foto y bloques) · `x-profile-block` (átomo del "Sobre mí") · `x-project-row` (fila de listado editorial) · `x-featured-card` (destacado Home) · `x-video-embed` (YouTube click-to-load con poster) · `x-download-button` (acento de sección, muestra peso/formato) · `x-prose` (tipografía de body Markdown) · `x-figure` (imagen + alt).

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
