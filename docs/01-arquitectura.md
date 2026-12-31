# 01 · Propuesta de arquitectura

**Proyecto:** portfolio profesional multidisciplinario de Pedro Cuomo Ghio (música/producción, desarrollo de software, ciencia política).
**Principio rector:** una sola app Laravel 13, tres verticales con identidad propia y **base de datos propia cada una**, backoffice unificado hecho en **TALL puro** (sin Filament ni kits externos).
**Revisión:** v2 (2026-12-27) — incorpora Laravel 13, Livewire 4, PostgreSQL en todos los entornos, bases separadas por negocio, "Sobre mí" por sección y admin propio sin Filament.

---

## 1. Stack

| Capa | Elección | Justificación |
|---|---|---|
| Framework | **Laravel 13.x** (PHP ≥ 8.3; local 8.4.11) | Versión pedida; soporte de seguridad hasta marzo 2028 |
| Interactividad | **Livewire 4.x** | Formularios del backoffice, filtros y editores de bloques sin SPA; compatible con Laravel 13 |
| CSS | **Tailwind CSS 4** | Sistema de diseño con tokens (colores por sección) |
| JS | **Alpine.js** (solo donde haga falta; viene con Livewire) | Menú mobile, detalles de UI puntuales |
| Backoffice | **TALL puro: Laravel + Livewire 4 + Alpine + Tailwind, componentes propios** | Sin Filament, sin Flux UI, sin Nova ni kits de componentes |
| Editor de texto | **Markdown** en `<textarea>` → HTML con `league/commonmark` (`Str::markdown`) | Cero dependencias de WYSIWYG/Tiptap; el contenido es portable y seguro (`html_input: strip`) |
| BD | **PostgreSQL en dev, tests y prod** (misma versión mayor, p. ej. 17/18) | Una conexión por negocio; ver §3 y §5 |
| Archivos | **Cloudflare R2 (driver S3 de Laravel)** | `downloads` privado + `media` público, con prefijo por sección en dev y prod |
| Música | **YouTube IFrame embed** (click-to-load, poster vía oEmbed) | Sin infraestructura de audio propia |
| Tests | **Pest** | Tests por etapa: modelo + feature |
| Entorno dev | **Laravel Sail (Docker Compose)**: `laravel.test` (PHP 8.4) + `pgsql` (`postgres:18-alpine`) | Dev y tests reproducibles, sin depender del PHP/PostgreSQL del host |
| Imágenes | Validación + conversión a WebP en upload (GD nativo; `spatie/image` solo si hace falta) | Optimización sin runtime pesado |

**No se instala:** Filament, Flux UI, Nova, kits de componentes, Inertia, Sanctum, Horizon, CMS, paquetes de IA embebida. Toda dependencia nueva se justifica en el commit.

## 2. Topología: qué vive dónde

```
pedrocuomoghio.com (dominio principal)
 ├── Público  → Laravel 13 (nginx + php-fpm, VPS convencional)
 │    ├── / , /musica , /desarrollo , /ciencia-politica , /contacto
 │    ├── /descarga/{ulid}   → resuelve en las 3 BD de negocio → URL firmada R2 (TTL 5 min)
 │    └── /admin             → backoffice TALL propio (misma app, auth de Laravel)
 │
 ├── PostgreSQL — 4 bases separadas (mismo cluster en dev; roles separados en prod)
 │    ├── portfolio_core      → admin/users, sesiones/cache/cola, settings, contact_messages
 │    ├── portfolio_music     → projects, downloadables, media, profile, profile_blocks
 │    ├── portfolio_dev       → projects, downloadables, media, profile, profile_blocks
 │    └── portfolio_politics  → projects, writings, downloadables, media, profile, profile_blocks
 │
 ├── Cloudflare R2
 │    ├── downloads/ (privado) → prefijos music/ · dev/ · politics/
 │    └── media/ (público)     → prefijos music/ · dev/ · politics/
 │
 └── Asistente Hermes + OpenCode Go → OTRO dominio, OTRO servidor.
      El portfolio solo publica su ficha, enlace y video. Cero acoplamiento.
```

- El backoffice vive en **un solo dominio y una sola app** (`/admin`), pero cada vertical administra **exclusivamente su conexión**: música escribe en `portfolio_music`, desarrollo en `portfolio_dev`, política en `portfolio_politics`. La base `core` solo guarda lo transversal (auth, sistema, ajustes del sitio, bandeja de contacto).
- "No mezclar negocios" se traduce en **bases de datos distintas**, no en tres apps distintas. Si un día una vertical necesita mudarse a otro servidor, solo cambian las variables de entorno de su conexión.

## 3. Aislamiento por negocio: 4 conexiones, 4 bases

Conexiones en `config/database.php` (driver `pgsql`):

| Conexión | Base dev | Base test | Contenido |
|---|---|---|---|
| `core` (default) | `portfolio_core` | `portfolio_core_test` | `users`, `sessions`, `cache`, `jobs`, `settings`, `contact_messages` |
| `music` | `portfolio_music` | `portfolio_music_test` | `profiles`, `profile_blocks`, `projects`, `downloadables`, `downloadable_project`, `media` |
| `dev` | `portfolio_dev` | `portfolio_dev_test` | mismas tablas que `music` |
| `politics` | `portfolio_politics` | `portfolio_politics_test` | mismas tablas que `music` + `writings` |

Reglas:

- **Cero JOINs y cero FKs entre bases.** Cada negocio es autocontenido: sus obras, descargables, imágenes y su "Sobre mí" viven en su propia base.
- **IDs ULID en todo el contenido de negocio** (`projects`, `writings`, `downloadables`, `media`, `profiles`, `profile_blocks`): un ULID es único entre las 3 bases, lo que permite resolver `/descarga/{ulid}` sin conocer la sección.
- **Agregación en PHP, no en SQL.** La Home no consulta ninguna base: solo enlaza las tres landings. El resolver de descargas busca el ULID en las 3 conexiones (PK indexada) y devuelve 404 si no está publicado; cualquier dato que cruce verticales se combina en PHP.
- **En producción**, cada conexión usa un rol de PostgreSQL con permisos solo sobre su base (`portfolio_core_app`, `portfolio_music_app`, `portfolio_dev_app`, `portfolio_politics_app`). En dev local alcanza un único usuario de PostgreSQL.
- **Backups y restores independientes** por base; un error de migración en una vertical no toca a las otras.
- **Costo asumido:** migraciones, seeders y tests corren sobre 4 conexiones. Se encapsula una sola vez en etapa 1 (ver `docs/03-modelo-de-datos.md`).
- No existe tabla `sections`: las tres verticales son catálogo fijo en código (`App\Enums\Section` + `config/sections.php`: key, slug, label, accent, conexión, namespace de modelos). No se editan desde el admin.

Variables de entorno (mismo host/usuario o por conexión, según entorno):

```dotenv
DB_CONNECTION=core
DB_HOST=127.0.0.1
DB_PORT=5432
DB_USERNAME=portfolio
DB_PASSWORD=...
DB_CORE_DATABASE=portfolio_core
DB_MUSIC_DATABASE=portfolio_music
DB_DEV_DATABASE=portfolio_dev
DB_POLITICS_DATABASE=portfolio_politics
```

## 4. Modelo de dominio (resumen)

- **Profile + ProfileBlock** — el "Sobre mí" **de cada vertical**, en su propia base. `profiles` es singleton por base (`headline`, `summary`, foto) y `profile_blocks` son átomos editables y ordenables (`kicker`, `title`, `body` Markdown). **No existe un "Sobre mí" general**; cada sección muestra el suyo en su landing (la Home solo enlaza las tres secciones).
- **Project** — obra de la vertical con `kind` (música: track/production/plugin; desarrollo: web_app/tool/architecture/experiment/assistant; política: policy_project/research_line). Una tabla `projects` por base, un solo patrón de CRUD.
- **Writing** — solo en `portfolio_politics`: informes, ensayos y artículos (texto largo + PDF descargable + tags).
- **Downloadable** — archivo protegido de la vertical (presets, plugins, PDFs, docs). Se sirve siempre por `/descarga/{ulid}` → URL firmada R2 (TTL 5 min).
- **Media** — imágenes de la vertical (portadas, fotos de perfil), con `alt_text` obligatorio.
- **Settings** (core) — datos de contacto/redes (`contact_email`, `github_url`, `linkedin_url`). No es un perfil.
- **ContactMessage** (core) — bandeja del formulario de contacto.

Detalle completo en `docs/03-modelo-de-datos.md`.

## 5. PostgreSQL en todos los casos

**Decisión: PostgreSQL en desarrollo, tests y producción. Sin SQLite en ningún entorno.**

- Misma versión mayor en dev y prod para evitar sorpresas de sintaxis/colaciones.
- **Dev y tests con Laravel Sail**: `compose.yaml` define `laravel.test` (PHP 8.4 con `pdo_pgsql`/`pgsql`) y `pgsql` (`postgres:18-alpine`, puerto 5432 publicado, volumen `sail-pgsql`). `docker/postgres/init/01-databases.sql` crea las 8 bases (4 dev + 4 test) al inicializar el volumen.
- En la máquina host (Windows/XAMPP) quedaron habilitadas `pdo_pgsql` y `pgsql` en `C:\xampp\php\php.ini`; aun así el día a día corre dentro del contenedor: `docker compose exec -T laravel.test php artisan …`, o los scripts `composer db:migrate`, `composer db:seed`, `composer test`.
- En Windows, el script `sail` requiere WSL; fuera de WSL se usa `docker compose` directamente sobre el `compose.yaml` de Sail (mismo stack, sin wrapper).
- `phpunit.xml` apunta a las bases `_test` de PostgreSQL; nunca a `:memory:`.
- Texto largo y búsqueda: `ILIKE` en título/resumen alcanza a esta escala; `pg_trgm` o full-text de PostgreSQL quedan disponibles si hiciera falta, sin cambiar de motor.
- Colaciones con acentos: `collate "es-x-icu"` en las columnas que se ordenen alfabéticamente si hace falta.

## 6. Descargables protegidos (R2)

- Bucket `downloads`: **privado**, con prefijo de sección (`music/…`, `dev/…`, `politics/…`). El registro `downloadables` vive en la base de su negocio.
- Ruta pública `GET /descarga/{ulid}` (no indexable): el resolver busca el ULID en las 3 conexiones de negocio → verifica `published_at` → `Storage::disk('r2')->temporaryUrl(..., now()->addMinutes(5))` → 302 e incrementa el contador.
- Bucket `media`: público, con prefijo de sección; servido por dominio R2/custom domain con cache.
- En dev, `r2` se reemplaza por un disk local privado con el mismo flujo de `temporaryUrl` → paridad dev/prod.

## 7. Backoffice: TALL puro (sin Filament)

- **Stack:** rutas web + componentes Livewire 4 + vistas Blade + Tailwind 4. Sin Filament, Flux, Nova ni librerías de tablas/forms.
- **Rutas anidadas por vertical** (`/admin/music/...`, `/admin/dev/...`, `/admin/politics/...`): cada componente Livewire recibe la `Section` y trabaja **solo** contra la conexión de esa sección. Los componentes de UI (tabla, formulario, subidor de archivos, editor de bloques, ordenar arriba/abajo) son compartidos y parametrizados; no se duplican tres veces.
- **Editor de "Sobre mí":** un formulario para `headline`/`summary`/foto + lista ordenable de `profile_blocks` (kicker, título, cuerpo Markdown). Sin drag & drop con librerías: botones subir/bajar con `sort_order`.
- **Cuerpo de obras/publicaciones:** Markdown con vista previa opcional; render seguro con CommonMark.
- **Auth:** guard de sesión de Laravel, un único usuario admin creado por seeder, sin registro público, rate limit en login y gate `admin`. Opcional 2FA TOTP en etapa 5 si se pide.
- **Aislamiento:** ninguna pantalla del admin de una vertical puede leer o escribir otra base; test explícito de ello.

## 8. Seguridad y calidad

- `/admin`: sesiones `secure` + `http_only`, rate limit en login (5 intentos fallidos por minuto y usuario+IP, con mensaje genérico y tiempos igualados), sanitización de entradas del admin (`SanitizeAdminInput`: normaliza UTF-8, quita bytes de control y etiquetas HTML de campos planos; los cuerpos Markdown se renderizan con `html_input: strip`), URLs de contacto solo `http`/`https`, slugs normalizados, opcional allowlist de IP en nginx, sin registro público.
- Contacto: validación server-side con Form Requests, honeypot simple (sin reCAPTCHA), `throttle:6,1`, mail configurable + registro en `contact_messages` (core).
- SEO: meta/OG por página y por contenido, sitemap propio, robots, JSON-LD `Person`/`CreativeWork`; sin paquetes pesados salvo justificación.
- Accesibilidad: landmarks, skip-link, foco visible con acento de sección, contraste AA, `alt` obligatorio, `prefers-reduced-motion`.
- Pint para PHP, Pest en cada etapa.

## 9. Riesgos y decisiones abiertas

| # | Riesgo / decisión | Estado / mitigación |
|---|---|---|
| 1 | Admin sin Filament implica construir tabla, formularios y uploads propios | **Decidido: TALL puro.** Componentes propios reutilizables; presupuestado en etapa 5. |
| 2 | SQLite en dev | **Descartado.** PostgreSQL en dev, tests y prod; requiere habilitar `pdo_pgsql`/`pgsql` y levantar PostgreSQL local. |
| 3 | Sobrecosto de 4 bases (migraciones, seeders, tests multi-conexión) | Encapsulado en scripts de Composer + caso base de tests en etapa 1; seeders por conexión. |
| 4 | Resolver descargas entre 3 bases | ULID + búsqueda por PK en 3 conexiones; simple y acotado a un helper. |
| 5 | R2 requiere cuenta + keys antes de la etapa 2 | Dev con disk local privado equivalente; swap a R2 solo por `.env`. |
| 6 | YouTube rompe el minimalismo | Wrapper click-to-load con poster oEmbed; sin iframe hasta interacción. |
| 7 | Colores naranja/violeta/azul pueden verse "template" | Tokens desaturados profundos + regla de 1 acento por página (`docs/04-diseno.md`). |
| 8 | Duplicación conceptual entre proyecto y publicación en política | `writings` solo texto largo; `projects` para ideas/proyectos/líneas; slugs únicos entre ambos dentro de `portfolio_politics`. |
| 9 | Asistente de administración pública fuera de este repo | Solo ficha/enlace/video; prohibido por AGENTS.md alojar su infraestructura o configuración aquí. |
| 10 | Docker Desktop en Windows: el context activo debe ser `desktop-linux` y el daemon puede quedar colgado tras suspensión | Reiniciar Docker Desktop si `docker info` falla; dev usa `docker compose` directo (el wrapper `sail` solo aplica en WSL). Puerto web: `APP_PORT=8000`. |
