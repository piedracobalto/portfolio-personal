# AGENTS.md — Portfolio Pedro Cuomo Ghio

Guía para agentes/collaborators que trabajen en este repo. Leer antes de tocar código.

## Qué es
Sitio de presentación profesional (NO e-commerce, NO app, NO IA embebida) con 3 verticales: Música (naranja), Desarrollo (violeta), Ciencia Política (azul), cada una con **su propia base de datos** y su propio "Sobre mí" atomizado, más backoffice `/admin` en la misma app hecho en **TALL puro**.

## Stack (inmutable sin aprobación explícita)
Laravel 13 · Livewire 4 · Tailwind CSS 4 · Alpine solo donde haga falta · PostgreSQL en dev, tests y prod (4 conexiones: `core`, `music`, `dev`, `politics`) · Docker con Laravel Sail (`compose.yaml`: `laravel.test` PHP 8.4 + `postgres:18-alpine`) · R2 (S3) para descargables · YouTube embeds · Pest · Laravel Pint · admin propio Blade + Livewire 4.
**Prohibido:** Filament, Flux UI, Nova, kits de componentes, SQLite (en cualquier entorno), Inertia, WYSIWYG/Tiptap.

## Líneas rojas del proyecto
1. **Prohibido** integrar asistentes/agents/IA en el sitio. El asistente de administración pública es un proyecto externo con dominio propio: solo link, embed de video y ficha.
2. **Prohibido** agregar dependencias no solicitadas ("no incorporar dependencias innecesarias"). Cada paquete nuevo: justificación en el commit. Admin = TALL puro, sin Filament ni librerías de UI.
3. **No** exponer URLs directas de archivos descargables: siempre `GET /descarga/{ulid}` → URL firmada (TTL 5 min).
4. **No** crear un segundo CRUD cuando `projects.kind` resuelve el caso. Un modelo de obras por vertical.
5. **No** features extra no pedidas en la etapa en curso. Etapa cerrada = lo del plan `docs/05-plan-por-etapas.md`, nada más.
6. **No** tocar config del dominio/infraestructura del asistente desde este repo.
7. **Aislamiento de negocios (bases separadas):** `core` es solo auth/sistema/`settings`/`contact_messages`; `music`, `dev` y `politics` son autocontenidas (perfil, obras, descargables, media). **Prohibido** JOINs o FKs entre bases, consultar otra conexión desde una vertical, o guardar contenido de negocio en `core`. La única agregación entre bases es en PHP (resolver de `/descarga/{ulid}`); la Home no consulta bases.
8. **PostgreSQL siempre:** prohibido SQLite en dev, tests y prod. `phpunit.xml` usa las 4 bases `_test` de PostgreSQL.
9. **"Sobre mí" por sección:** no existe perfil general ni tabla `sections`. Cada base tiene un `profiles` singleton + `profile_blocks` ordenables, que se muestran en la landing de esa vertical. La Home no muestra perfiles ni obras: solo enlaza las tres secciones.
10. **Conexión explícita:** todo modelo de negocio es subclase con `$connection` fijo (`App\Models\{Music,Dev,Politics}\...`). Nunca confiar en la conexión default para modelos de negocio ni usar `DB::connection()` dinámico fuera del resolver de descargas.

## Convenciones de código
- Arquitectura simple: Controllers flacos → Livewire components → Views Blade. Sin services/repository layers hasta que duelan.
- `App\Enums\Section` (+ `config/sections.php`) es la única fuente de verdad de key, slug, label, accent, conexión y namespace de modelos.
- Naming: modelos singulares en `App\Models\{Core,Base,Music,Dev,Politics}`; rutas públicas en español (`/musica`, `/descarga/...`); admin en inglés y anidado por vertical (`/admin/music/projects`, `/admin/dev/profile`, `/admin/politics/writings`, `/admin/settings`, `/admin/contacts`).
- IDs **ULID** en todo contenido de negocio (`projects`, `writings`, `downloadables`, `media`, `profiles`, `profile_blocks`).
- Slugs: transliteración automática + override manual en admin; únicos por base (y entre `projects` y `writings` en política).
- Cuerpos en Markdown → HTML con `Str::markdown` (`html_input: strip`); nunca renderizar HTML crudo del admin.
- Consultas públicas: scope `published()` (`whereNotNull('published_at')`). Orden: `sort_order`, `published_at desc`.
- Tests Pest en cada PR/etapa: model + feature mínimo (route 200, acceso admin, descarga, **aislamiento entre conexiones**).
- Laravel Pint para formato PHP; sin ESLint config propia (usa la del starter).

## Localización (ES/EN)
- Español por defecto sin prefijo (`/`, `/musica`, `/desarrollo`, `/ciencia-politica`); inglés bajo `/en` (`/en`, `/en/musica`, `/en/desarrollo`, `/en/ciencia-politica`, subsecciones incluidas). Los slugs de sección/subsección se mantienen en español en ambos idiomas.
- `App\Http\Middleware\SetLocale` (global) fija el locale según el primer segmento de la URL (`en` → inglés, resto → español), incluso en páginas de error.
- Textos fijos en `lang/{es,en}/{sections,site,errors}.php` con `__()`; `Section` resuelve labels, footer, subsections y kinds desde `sections.*` (ya no hay copy en `config/sections.php`).
- En vistas: `localized_route('sections.show', ...)`, `locale_route($locale)` y `<x-locale-switch />` (selector ES/EN en Home y header de landings). El `<html lang>` refleja el locale activo.
- Contenido de negocio: columnas `*_en` nullable junto a las columnas base en español (`profiles`, `profile_blocks`, `projects`, `writings`); los modelos base usan `HasLocalizedFields` con accesores que caen al español si falta la traducción. Los seeders cargan ambos idiomas (ES + EN). Los tests de idioma están en `tests/Feature/LocalizationTest.php`.

## SEO / AEO (`public/llms.txt`)
- `public/llms.txt` se sirve en `/llms.txt` y es el resumen del sitio para buscadores y asistentes de IA (formato de [llmstxt.org](https://llmstxt.org)): describe qué es el sitio, las tres secciones con sus subsecciones y blog, idiomas, notas de citación y qué no indexar.
- **Obligatorio mantenerlo actualizado en el mismo PR/commit** en que cambie algo público: rutas (`routes/web.php`), secciones/subsecciones/tipos de contenido (`config/sections.php`), idiomas, blog, buscador, descargables, contacto/redes o páginas de detalle nuevas (obras, publicaciones, sitemap, etc.).
- Escribirlo con hechos verificables del sitio, en español con el resumen en inglés, URLs relativas a la raíz (sin hardcodear dominio hasta que exista) y **sin** inventar biografía, features no implementadas (detalle de obra, formulario de contacto, etc.), credenciales ni datos internos.
- Si cambia `config/sections.php`, actualizar también las listas de `public/llms.txt`; `tests/Feature/LlmsTxtTest.php` falla si falta alguna sección, subsección o idioma.

## Blog y administración
- **Blog por sección:** tabla `posts` en la base de cada vertical (`App\Models\Base\Post` + subclases `Music\Post`, `Dev\Post`, `Politics\Post`), con `topic`, `title/summary/body` + `*_en`, `slug` único por base, `published_at`. Temas sugeridos por sección en `config/sections.php` → `topics` (labels en `lang/*/sections.php`). Público: `/{seccion}/blog` (filtro `?topic=`, subsección `blog` del header) y `/{seccion}/blog/{slug}`, en ES y bajo `/en`.
- **Admin TALL (Blade + controllers + Tailwind, sin librerías):** `/admin` muestra el login si no hay sesión y el dashboard si ya iniciaste sesión (no hay botón de login en el sitio público). Login por sesión con `users` de `core` aceptando usuario o email; usuario `administrador-pedro-cuomo-ghio` (alta/actualización en la migración core `2026_12_28_000001_add_username_to_users_and_upsert_admin`; credenciales locales en `.admin-credentials.md`, ignorado por git). Gate `admin`. Rutas en `routes/web/admin.php`: globales `/admin/settings` (settings de `core`: mail principal del sitio, mails de contacto por sección, GitHub y LinkedIn) y `/admin/contacts` (bandeja `contact_messages`); por sección con claves en inglés (`/admin/music`, `/admin/dev`, `/admin/politics`): todas las subsecciones con CRUD filtrado por `kind`/fuente (`?subsection=`), Blog (posts), Obras (`projects`), Publicaciones (`writings`, solo politics), **Sobre mí** (perfil + bloques ordenables), **Footer** (titular/texto/bajada ES/EN + email/GitHub/LinkedIn propios + ABM de redes sociales YouTube/Instagram/X), **Descargables** (archivo privado en `local-private`/R2, público vía `/descarga/{ulid}` con URL firmada/stream y contador) y **Media** (imágenes en disk `public` con `alt` obligatorio). Además: **Crear** (`/admin/create`, asistente sección → subsección → categoría → subcategoría), **Categorías** (`/admin/{section}/categories`, CRUD de `categories`/`subcategories` por base con orden automático y sincronización de slugs; borrado bloqueado si la categoría tiene subcategorías o contenido asociado y si la subcategoría es usada por contenido, sin cascada ni `SET NULL`), buscador por sección (`/admin/search?section&q`, filtros `?q=` en listados; público `/{seccion}/buscar?q=`), selects con **Tom Select** (`resources/js/admin.js` + `resources/css/admin.css`) y orden de contenido automático al crear. **Debugbar** (`barryvdh/laravel-debugbar`, solo dev local con `APP_ENV=local` + `APP_DEBUG`) para inspeccionar queries y vistas.
- **Footer por sección editable:** columnas en `profiles` (`footer_heading*`, `footer_text*`, `footer_tagline*`, `contact_email`, `contact_github_url`, `contact_linkedin_url`) + tabla `social_links` por vertical (ABM de YouTube, Instagram y X, una entrada por red y perfil, con logo propio `x-social-icon` en el footer); si un campo de contacto está vacío cae a `lang`/`settings` de `core`. Contenido y contacto siempre en la base de la vertical.

## Sistema de diseño (ver docs/04-diseno.md)
- Tokens Tailwind en `resources/css/app.css` con `@theme static`: `paper`, `ink`, `ink-soft`, `line`, `accent-music` (#C2410C), `accent-dev` (#6D28D9), `accent-politics` (#1D4ED8) y `politics-party-1..6` (seis colores de las personas de la mesa redonda en rosca). Debe ser `static` porque los acentos se usan vía `var(--color-accent-*)` en estilos inline; si no, Tailwind no emite las variables.
- **Todo el sitio es oscuro** (`bg-ink` + `text-paper`): Home, landings de sección, header y footer. Sobre oscuro, el acento puro se usa en superficies teñidas (`surface-tinted` 14%, `surface-tinted-soft` 7%), bordes, barridas y fondos plenos; para texto/kickers/iconos chicos va `--accent-text` (`color-mix` 58% acento + blanco, contraste AA).
- Regla: 1 acento por página (el de la sección). **Excepción Home:** pantalla oscura (`bg-ink`) con solo el nombre y tres baldosas horizontales, cada una con fondo oscuro del color de su sección (naranja/violeta/azul). **Excepción Política:** la mesa redonda en rosca usa seis colores propios (`politics-party-1..6`) solo en los puntos que representan personas; el resto de la página mantiene el azul.
- **Tipografía por sección** vía `[data-section='music'|'dev'|'politics']` en `app.css` (sobrescribe `--font-serif`/`--font-sans`/`--font-mono`; el `<body>` público y cada botón de la Home llevan `data-section`): Música = Instrument Serif + Instrument Sans (títulos de bloque en itálica); Desarrollo = todo JetBrains Mono con prefijos de consola `$ `, `> `, `// `; Política = Times New Roman + Verdana para etiquetas. Base/Home = Fraunces + Inter + JetBrains Mono.
- Cada landing de sección incluye su propio bloque "Sobre mí" (`#sobre-mi`) sobre una banda `surface-tinted` (color de la sección) con `headline`, `summary`, foto y bloques atómicos. No hay `/sobre-mi` global.
- **Header de landing:** la marca `Pedro Cuomo Ghio` es texto plano, **nunca un enlace al Home**; la nav muestra solo `Inicio` + las subsecciones de la sección actual (config `sections.*.subsections`, rutas `/{section}/{subsection}`), nunca enlaces a las otras secciones. Las páginas de subsección filtran por `kind` (`writings` en informes/ensayos de política; `projects` en el resto).
- **Footer por sección:** solo habla del tópico de la sección actual (`config/sections.php` → `sections.*.footer`: `heading`, `text`, `tagline`; kicker `Contacto · <Sección>`); prohibido el copy general de las tres disciplinas. Las subsecciones heredan el footer de su sección. Siempre incluye el crédito exacto `2026 · Hecho por Pedro Cuomo Ghio · GitHub` con enlace a `https://github.com/piedracobalto/portfolio-personal`.
- **Cada landing tiene layout propio, no una plantilla recoloreada** (ver `docs/04-diseno.md`): Música = `music-hero` con vinilo SVG de fondo, waveform (`x-waveform`), bloques `01/02/03` en itálica y "Repertorio" con waveforms por obra; Desarrollo = `dev-terminal` con `x-terminal-bar` (`~/desarrollo/sobre-mi.md`), prompts `$`/`>`/`//`, tags `[kind]` y flecha `→`, más **conexión de red animada** en el hero (`.dev-net`: `$ ping portfolio.dev_`, `conectado · 12 ms`, paquetes cliente→servidor en loop con `dev-packet` y anillo `dev-ping`); Política = `politics-abstract` con bloque "Resumen" y capitular, doble filete, bloques `I./II./III.` y Times bold, más **hemiciclo animado** (`.politics-hemicycle`, 52 escaños con `politics-seat`) y **ficha de investigación** en grilla 2×2 (`.politics-dossier`: Objeto · Líneas · Método · Enfoque) bajo el resumen. `x-project-row` tiene tres variantes internas según `Section`; héroes en `resources/views/sections/partials/`. **Música** es la más creativa y luminosa: paleta cálida (`--music-amber #ffb26b`, `--music-cream #fff1e6`), fondo `#1b120d`, superficies teñidas más claras solo bajo `body[data-section='music']` (`.surface-tinted` / `.surface-tinted-soft`), vinilo girando (`music-spin`), waveforms vivas (`.music-wave-live` reutiliza `panel-wave`), **cadena de producción** en el hero (`.music-chain`: Grabación · Edición · Mezcla · Masterización en 2×2), panel de notas, **bloque de obras claro `.music-works` (`#f4e3d2` con texto espresso `#2b140a` y acentos `#c2410c`/`#9a3412`)** y filas `.music-row` con hover naranja y waveform que vibra. Sin badges ni “Lado A/B”. Todo respeta `prefers-reduced-motion`.
- Componentes compartidos en `resources/views/components/` (`x-layouts.gate`, `x-layouts.public`, `x-section-icon`, `x-waveform`, `x-terminal-bar`, `x-site.header`, `x-site.footer`, `x-kicker`, `x-profile-block`, `x-project-row`, `x-video-embed`, `x-download-button`, `x-prose`, `x-figure`…). Reutilizar antes de crear.
- Home = experiencia de entrada (`x-layouts.gate`): **preloader CSS** (`.gate-preloader`: nombre + 3 barras de color + 3 cortinas verticales que suben y luego se elevan; `aria-hidden`, sin bloquear foco, oculto con `prefers-reduced-motion`) y luego **tres caminos** (`.gate-paths` / `.path-panel`): paneles a altura completa en fila (apilados en mobile), cada uno con fondo oscuro del color de su sección (`color-mix` 36% acento sobre `#121117`), chip de icono (`x-section-icon`), flecha en círculo, motivo propio grande (ondas SVG en Música, `>_` en Desarrollo, `§` en Política), nombre en la tipografía de su sección con tamaño calibrado (`.path-panel__label`) y `tagline` (config `sections.*.tagline`). Hover/focus: el panel se expande (`flex-grow: 1.45`), barre el color pleno de izquierda a derecha (`.path-panel__sweep`) y revela en el centro `.path-panel__reveal` (solo ≥768px): waveform animada + subsecciones en Música, `$ ls ~/desarrollo` con cursor en Desarrollo, mesa redonda en rosca (anillo + 6 puntos, uno por persona y cada uno de un color distinto, + diamante central de acuerdo) + subsecciones en Política. Las cabeceras de subsección (Música, Desarrollo y Política) no muestran contador de publicados. Al hacer clic se reproduce una **transición temática** full-screen (`#path-transition`, JS inline sin dependencias; se omite con `prefers-reduced-motion` o clic con modificador) antes de navegar: Música = ondas SVG que se dibujan + nodos que se conectan; Desarrollo = boot de terminal con líneas y barra; Política = arcos/recintos en perspectiva (`Antesala` → `Pasillo` → `Lobby`) + mesa redonda en rosca con seis personas de colores distintos y acuerdo central. Sin header/footer, sin perfiles, sin destacados, sin consultas a base, sin numerales.
- **Errores:** `resources/views/errors/` — página propia rojo `#ef2b3d` / negro `#09090b`, HTML + CSS inline autocontenido (sin Vite, DB ni JS) en `page.blade.php`; vistas exactas para 401/402/403/404/419/429/500/503 + fallbacks `4xx`/`5xx` para cualquier código. Copy **para el usuario, sin jerga técnica** (sin “HTTP”, “solicitud inválida”, etc.: “No encontramos esta página”, “Tu sesión expiró”, “No fue tu culpa”). Tests en `tests/Feature/ErrorPageTest.php`.
- Accesibilidad: `alt` obligatorio en media, focus-ring con acento, contraste AA, `prefers-reduced-motion` respetado.
- Nada de: gradientes decorativos, cards con shadow genérica, animaciones de red decorativas/genéricas, iconos emoji en UI.

## Estructura actual (etapa 1)
```
app/
  Enums/Section.php
  Http/Controllers/          (HomeController, SectionController; Download/Contact en etapas 2–5)
  Http/Middleware/SetLocale.php (es sin prefijo, en bajo /en)
  Support/helpers.php        (localized_route, locale_route, alternate_locale)
  Livewire/Admin/            (etapa 5; componentes compartidos parametrizados por Section)
lang/                        (es/ y en/: sections.php, site.php, errors.php)
  Models/
    Core/                    (Setting, ContactMessage; User en core)
    Base/                    (lógica común sin conexión + trait RendersMarkdown)
    Music/ · Dev/ · Politics/ (subclases finas con $connection y relaciones)
config/sections.php · config/database.php (core, music, dev, politics)
compose.yaml                 (Sail: laravel.test PHP 8.4 + pgsql postgres:18-alpine)
docker/postgres/init/01-databases.sql   (crea las 8 bases: 4 dev + 4 test)
docs/                        (documentación de arquitectura — mantenerla al día)
resources/
  views/ (components/layouts/{public,gate}, components/site/*, home, sections/show, componentes x-*)
  css/app.css                (tokens @theme static, fuentes self-host, prosa editorial)
routes/web.php               (público) · routes/web/admin.php (etapa 5, auth + gate admin)
database/migrations/
  core/                      (users, cache, jobs, sessions, settings, contact_messages)
  business/                  (media, profiles, profile_blocks, downloadables, projects, downloadable_project)
  politics/                  (writings)
database/seeders/            (CoreSeeder, MusicSeeder, DevSeeder, PoliticsSeeder)
public/llms.txt              (resumen del sitio para buscadores y asistentes de IA; mantener al día)
tests/TestCase.php           (migra las 4 bases _test y envuelve cada test en transacciones)
tests/Pest.php · tests/Feature/* (feature tests por sección + aislamiento entre bases)
```

## Flujo de trabajo
1. Trabajar por etapas del plan; cerrar cada una con `composer test` en verde, `npm run dev` activo para los assets y `vendor/bin/pint`.
2. Cambiar la docs si la implementación desvía de lo propuesto (docs es fuente de verdad junto con el plan aprobado). Si el cambio toca algo público, actualizar `public/llms.txt` en el mismo commit (ver SEO / AEO).
3. Commits pequeños por vertical: `feat(music): …`, `chore(deps): …`, `docs(plan): …`.
4. Dev: `docker compose up -d` (contenedores Sail: app en `http://localhost:8000` + PostgreSQL) y `npm run dev` en el host para Vite. En Windows el wrapper `sail` requiere WSL: usar `docker compose` directamente (`docker compose exec -T laravel.test php artisan …`). Nunca SQLite.
5. **Vite siempre en modo dev:** usar `npm run dev` (nunca `npm run build`). Los assets se sirven con el servidor de Vite.

## Comandos útiles
```bash
docker compose up -d --build          # app + PostgreSQL (Sail compose)
docker compose exec -T laravel.test php artisan <comando>
composer db:migrate                   # migra core + music + dev + politics
composer db:fresh                     # recrea esquema en las 4 bases
composer db:seed                      # CoreSeeder + seeders por vertical
composer test                         # Pest contra las 4 bases _test de PostgreSQL
npm run dev                           # Vite en modo dev (no usar npm run build)
```
