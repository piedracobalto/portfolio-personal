# 03 · Modelo de datos

**4 bases PostgreSQL, una por negocio + una core.** Sin FKs ni JOINs entre bases. Cada negocio es dueño de su "Sobre mí", sus obras, sus archivos y sus imágenes. Detalle de conexiones en `docs/01-arquitectura.md` §3.

```
portfolio_core                      portfolio_music / portfolio_dev              portfolio_politics
├── users                           ├── profiles (singleton)                     ├── (igual que music/dev)
├── sessions / cache / jobs         │     ├──< profile_blocks                   └── + writings ──> downloadables (pdf)
│                                   │     └──< social_links
├── settings                        ├── projects ──< downloadable_project >── downloadables
└── contact_messages                ├── projects.cover_media_id ──> media
                                    └── profiles.photo_media_id ──> media
```

## 1. Core (`portfolio_core`)

Tablas de sistema de Laravel (`users`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`) + dos propias:

### `users` (admin)
`id, name, username unique nullable, email unique, password, remember_token, timestamps`. Un solo usuario administrador (`username = administrador-pedro-cuomo-ghio`, creado/actualizado por la migración core `2026_12_28_000001_add_username_to_users_and_upsert_admin`); sin registro público; sin roles (gate `admin`). El login acepta usuario o email.

### `settings`
| col | tipo | notas |
|---|---|---|
| key | string PK | `contact_email`, `github_url`, `linkedin_url` |
| value | text nullable | |
| updated_at | timestamp | |

Solo lo transversal del sitio (datos de contacto y redes que usa el footer). **No** es un "Sobre mí".

### `contact_messages`
`id, name, email, topic nullable, subject nullable, body text, read_at timestamp nullable, created_at, updated_at`.
- `topic`: `general` · `music` · `dev` · `politics` (opcional, para orientar la respuesta; no mueve el mensaje a otra base).
- Índice `(read_at, created_at)`.

## 2. Esquema de negocio (se repite en `portfolio_music`, `portfolio_dev`, `portfolio_politics`)

Todos los IDs de contenido son **ULID** (`char(26)` en PG) para que sean únicos entre las tres bases. FKs solo dentro de la misma base.

### `profiles` — "Sobre mí" de ESTA vertical (singleton)
| col | tipo | notas |
|---|---|---|
| id | ulid PK | fila única (`Profile::current()`); una por base |
| headline | string | frase de posicionamiento propia de la sección (cabecera de su landing y título de página) |
| summary | text | 1–2 frases para la cabecera de la landing y meta description |
| photo_media_id | FK → media nullable | foto/retrato propio de esta faceta |
| timestamps | | |

### `profile_blocks` — átomos del "Sobre mí"
| col | tipo | notas |
|---|---|---|
| id | ulid PK | |
| profile_id | FK → profiles | |
| kicker | string(60) nullable | ej. `TRAYECTORIA`, `PROCESO`, `STACK`, `LÍNEAS` |
| title | string nullable | |
| body | text | Markdown (`html_input: strip`) |
| sort_order | smallint default 0 | orden manual (botones subir/bajar en admin) |
| timestamps | | |

Índice `(profile_id, sort_order)`.

### `social_links` — redes sociales del footer por sección
| col | tipo | notas |
|---|---|---|
| id | ulid PK | |
| profile_id | FK → profiles | |
| platform | string(20) | `youtube` · `instagram` · `x` (enum `SocialPlatform`) |
| url | string | `http`/`https` validado; se muestra en el footer con el logo de la red (`x-social-icon`) |
| timestamps | | |

Único `(profile_id, platform)`: una entrada por red en cada sección. ABM en `/admin/{music|dev|politics}/footer` (rutas `admin.footer.social-links.*`).

**Traducciones EN:** `profiles` (`headline_en`, `summary_en`), `profile_blocks` (`kicker_en`, `title_en`, `body_en`), `projects` (`title_en`, `summary_en`, `body_en`, `role_en`), `writings` (`title_en`, `summary_en`, `body_en`) y `posts` (`title_en`, `summary_en`, `body_en`) son columnas nullable que acompañan al texto base en español. Los modelos base (`HasLocalizedFields`) exponen el texto del locale activo y caen al español si la columna inglesa está vacía; los seeders cargan ambos idiomas.

**Footer y contacto por sección:** viven en `profiles` (`footer_heading`, `footer_heading_en`, `footer_text`, `footer_text_en`, `footer_tagline`, `footer_tagline_en`, `contact_email`, `contact_github_url`, `contact_linkedin_url`) y en `social_links` (YouTube/Instagram/X). Si un campo está vacío, el footer cae al texto de `lang` y a los `settings` globales de `core`. Se editan desde `/admin/{music|dev|politics}/footer`.

### `categories` y `subcategories` — taxonomía dinámica por vertical
Se repiten en las 3 bases de negocio (`App\Models\Base\Category/Subcategory` + subclases). Cada sección gestiona su propia taxonomía desde `/admin/{section}/categories` (CRUD con orden automático y slugs normalizados); la migración inicial siembra las categorías equivalentes a `config/sections.php`.

| tabla | col | tipo | notas |
|---|---|---|---|
| categories | id | ulid PK | |
| categories | source | string(20) | `projects` · `posts` · `writings` (politics) |
| categories | subsection | string(60) | slug de subsección (`canciones`, `blog`, `informes`, etc.) |
| categories | slug | string(80) | único por `(source, subsection)`; se sincroniza con `kind`/`topic` del contenido al renombrarlo |
| categories | name / name_en | string | editable desde el admin |
| categories | sort_order | smallint | automático (siguiente al final del grupo) |
| subcategories | id | ulid PK | |
| subcategories | category_id | FK → categories | restrict on delete (sin cascada: primero se vacía la subcategoría) |
| subcategories | slug | string(80) | único por categoría |
| subcategories | name / name_en | string | editable desde el admin |
| subcategories | sort_order | smallint | automático |

`projects.subcategory_id`, `posts.subcategory_id` y `writings.subcategory_id` son FK nullable → `subcategories` (`restrictOnDelete`, nunca `nullOnDelete`). Una categoría solo se borra si no tiene subcategorías ni contenido asociado; una subcategoría solo se borra si ningún contenido la referencia. Los slugs de categoría en contenido (`projects.kind`, `writings.kind`, `posts.topic`) se validan contra `categories` en el admin y se filtran por subsección.

### `posts` — blog de la vertical (se repite en las 3 bases de negocio)
| col | tipo | notas |
|---|---|---|
| id | ulid PK | |
| topic | string(60) | slug de `categories` (`source=posts`, `subsection=blog`); la migración siembra las claves históricas de `config/sections.php` → `topics` |
| subcategory_id | ulid FK nullable | → `subcategories` de la base |
| title / title_en | string | |
| slug | string unique (por base) | |
| summary / summary_en | text | |
| body / body_en | text | Markdown (`html_input: strip`) |
| sort_order | smallint default 0 | |
| published_at | timestamp nullable | null = borrador |
| timestamps | | |

Índice `(published_at, sort_order)` e índice por `topic`. Público: `/{seccion}/blog` (filtro `?topic=`) y `/{seccion}/blog/{slug}`; en inglés bajo `/en`.

Contenido esperado por vertical (se siembra desde el CV de cada disciplina y se edita desde `/admin/<seccion>/profile`):
- **Música:** trayectoria, formación (producción musical y composición), docencia de música, proceso de grabación/mezcla/producción en Reaper, instrumentos/gear, plugins propios.
- **Desarrollo:** perfil, experiencia (backend, docencia y gestión pública), formación y certificaciones, stack (mono), herramientas propias, automatización/IA, idiomas, nota sobre el asistente de administración pública como proyecto externo.
- **Política:** formación (Licenciatura en Ciencia Política, UBA), líneas de investigación (tecnología, Estado, IA), publicaciones, docencia (planificar, escuchar y explicar), método de investigación (incluye el uso declarado de agentes de IA en análisis).

Las tres verticales incluyen un bloque de **docencia** (UADE desde 2023 y escuelas públicas 2017–2022) orientado a su oficio: planificar, escuchar y explicar mejor una idea.

### `projects` — obras de la vertical
| col | tipo | notas |
|---|---|---|
| id | ulid PK | |
| kind | string | slug de `categories` (`source=projects`, según subsección): música `track·production·plugin`; desarrollo `web_app·tool·architecture·experiment·assistant`; política `research_line` (más categorías nuevas que se creen) |
| subcategory_id | ulid FK nullable | → `subcategories` de la base |
| title | string | |
| slug | string unique (por base) | transliteración + override manual |
| summary | text | 1–2 frases; teaser y meta description |
| body | text | Markdown: proceso, contexto, stack, resultados |
| year | smallint nullable | |
| role | string nullable | ej. "Producción, mezcla y master" |
| external_urls | json nullable | `{youtube, github, demo, site}` |
| cover_media_id | FK → media nullable | |
| sort_order | smallint default 0 | orden manual de la landing |
| published_at | timestamp nullable | null = borrador |
| timestamps | | |

Índice: `(published_at, sort_order)`.

### `writings` — solo `portfolio_politics`
| col | tipo | notas |
|---|---|---|
| id | ulid PK | |
| kind | string | slug de `categories` (`source=writings`): `report` (informe) · `essay` (ensayo) · `article` (artículo) |
| subcategory_id | ulid FK nullable | → `subcategories` de la base |
| title, slug unique (por base) | | slug único también frente a `projects` de la misma base (validación) |
| summary | text | |
| body | text | Markdown, texto largo |
| tags | json nullable | filtros futuros / líneas |
| pdf_downloadable_id | FK → downloadables nullable | PDF canónico |
| sort_order | smallint default 0 | |
| published_at | timestamp nullable | |
| timestamps | | |

### `downloadables`
| col | tipo | notas |
|---|---|---|
| id | ulid PK | único global entre las 3 bases |
| title | string | |
| description | text nullable | |
| disk | string | `r2` (prod) / `local-private` (dev) |
| path | string | prefijo de sección: `music/…`, `dev/…`, `politics/…` |
| filename | string | nombre amigable de descarga |
| size_bytes | bigint | |
| mime_type | string | |
| version | string nullable | |
| format | string nullable | ej. VST3/AU/CLAP, PDF |
| downloads_count | unsigned int default 0 | |
| published_at | timestamp nullable | null = no descargable |
| timestamps | | |

### `downloadable_project` (pivot local)
`downloadable_id FK, project_id FK, sort_order smallint` — PK compuesta `(downloadable_id, project_id)`. En política, los PDFs de `writings` van por `writings.pdf_downloadable_id`.

### `media`
| col | tipo | notas |
|---|---|---|
| id | ulid PK | |
| path | string | bucket `media`, prefijo de sección |
| name | string | |
| alt_text | string NOT NULL | accesibilidad; vacío solo si es decorativa y se documenta |
| width, height | int nullable | |
| mime | string | |
| size_bytes | bigint | |
| timestamps | | |

## 3. Resolución entre bases (sin JOINs)

- **`/descarga/{ulid}`:** helper `DownloadableResolver` busca el ULID en `music`, `dev` y `politics` (PK indexada); si no está o `published_at` es null → 404. Si está → URL firmada R2 (5 min) + incremento de contador.
- **Home:** no consulta ninguna base; solo enlaza las tres landings con los tres botones de sección.
- **Detalle público de política:** el slug se busca en `writings` y `projects` de `portfolio_politics` (misma base); validación de unicidad cruzada al guardar.

## 4. Migraciones, seeders y tests

```
database/migrations/
  core/       users, sessions, cache, jobs, failed_jobs, settings, contact_messages
  business/   media, profiles, profile_blocks, social_links, downloadables, projects, downloadable_project
  politics/   writings
```

- Orden por conexión: `core` → `core/`; `music` y `dev` → `business/`; `politics` → `business/` y luego `politics/`.
- `docker/postgres/init/01-databases.sql` crea las 8 bases (4 dev + 4 test) la primera vez que se inicializa el volumen de PostgreSQL en Sail.
- Scripts de Composer (sin paquetería extra; ejecutan artisan dentro de `laravel.test`):
  - `composer db:migrate` → `migrate --database=core --path=database/migrations/core`, `--database=music|dev --path=database/migrations/business`, `--database=politics --path=database/migrations/business` y `--database=politics --path=database/migrations/politics`.
  - `composer db:fresh` (mismo recorrido con `migrate:fresh` + migración de `writings`) y `composer db:seed`.
- Seeders: `CoreSeeder` (settings, admin) · `MusicSeeder` · `DevSeeder` · `PoliticsSeeder` (cada uno crea su `Profile`, `ProfileBlock`s y contenido demo usando los modelos de su conexión; `DatabaseSeeder` los llama en orden).
- **Tests (Pest):** `phpunit.xml` define las 4 bases `_test` de PostgreSQL. `Tests\TestCase` migra las 4 conexiones una vez por proceso (`migrate:fresh` con el path de cada una) y envuelve cada test en transacciones en las 4 (`core`, `music`, `dev`, `politics`), con rollback en `tearDown`. Prohibido SQLite `:memory:`.

## 5. Modelos y conexiones

```
app/
  Enums/Section.php                 # music | dev | politics: slug, label, accent, conexión, namespace de modelos
  Enums/SocialPlatform.php          # youtube | instagram | x (redes sociales del footer)
  Models/
    Core/                           # Setting, ContactMessage, User  (conexión core / default)
    Base/                           # lógica común sin conexión: Project, Writing, Downloadable, Media, Profile, ProfileBlock, SocialLink
    Music/                          # subclases finas: $connection = 'music'
    Dev/                            # subclases finas: $connection = 'dev'
    Politics/                       # subclases finas: $connection = 'politics' (+ Writing)
```

- Cada subclase de negocio fija `protected $connection = '...'` y sus relaciones apuntan a modelos de su mismo namespace (`App\Models\Music\Downloadable`, etc.). **Nunca** se apoya en la conexión default para un modelo de negocio.
- `Section` es la única fuente de verdad para resolver `Section::Music->projectModel()` → `App\Models\Music\Project::class`; los componentes Livewire compartidos del admin reciben una `Section`.
- Sin morph maps: los vínculos son FKs/pivots locales.

## 6. Decisiones del modelo

1. **4 bases separadas** (core + 3 negocios): aislamiento total por vertical, backups y permisos independientes; sin JOINs entre bases.
2. **Sin tabla `sections`**: catálogo fijo en código (`Section` enum + config), no editable desde el admin.
3. **"Sobre mí" atomizado por sección**: `profiles` singleton + `profile_blocks` ordenables en la base de cada vertical. No hay perfil general.
4. **Un modelo `Project` por base + `kind`**: una tabla de obras por vertical, sin CRUDs duplicados; `Writing` solo existe en política.
5. **Descargables y media por negocio**: cada base gestiona sus archivos; R2 compartido con prefijos por sección.
6. **ULID en contenido de negocio**: IDs únicos entre bases; habilita `/descarga/{ulid}` sin exponer la sección.
7. **Drafts por `published_at` null**: sin estados múltiples.
8. **Slugs manuales con sugerencia automática** (transliteración), unicidad por base (y entre `projects` + `writings` en política).
9. **Core mínimo**: auth, sistema, ajustes del sitio y bandeja de contacto; nada de contenido de negocio.
