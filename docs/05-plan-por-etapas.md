# 05 · Plan de implementación por etapas

Cada etapa termina con: demo funcionando + `php artisan test` en verde + `npm run build` en verde + resumen breve de decisiones. No se adelantan features de etapas siguientes.

**Base fija (todas las etapas):** Laravel 13 · Livewire 4 · Tailwind 4 · Alpine mínimo · PostgreSQL en dev/tests/prod con 4 conexiones (`core`, `music`, `dev`, `politics`) · admin TALL propio sin Filament ni Flux.

## Etapa 1 — Esqueleto multi-base + Home · **implementada (pendiente gate visual)**
**Entorno (resuelto):**
- Extensiones `pdo_pgsql` y `pgsql` habilitadas en `C:\xampp\php\php.ini`; stack de desarrollo en Docker con **Laravel Sail** (`compose.yaml`: `laravel.test` PHP 8.4 + `postgres:18-alpine`).
- `docker/postgres/init/01-databases.sql` crea las 8 bases (`portfolio_{core,music,dev,politics}` y sus `_test`) al inicializar el volumen; el día a día usa `docker compose` / scripts de Composer (el wrapper `sail` requiere WSL).

**Implementación (hecha):**
- Scaffold Laravel 13 + Livewire 4 + Tailwind 4 + Pest (sin starter kit con Flux; sin Filament). Repo git.
- `config/database.php`: conexiones `core` (default), `music`, `dev`, `politics`; `.env.example` y `phpunit.xml` con PostgreSQL (sin SQLite).
- `App\Enums\Section` + `config/sections.php` (key, slug, label, accent, conexión, namespace de modelos).
- Migraciones separadas (`database/migrations/{core,business,politics}`) + scripts Composer `db:migrate`, `db:fresh`, `db:seed`, `test`.
- Modelos base + subclases finas por vertical con `$connection` explícita (`App\Models\Base`, `Core`, `Music`, `Dev`, `Politics`) y `Tests\TestCase` multi-conexión (migra las 4 bases `_test` y hace rollback por transacciones en las 4).
- Seeders: `CoreSeeder` (settings + admin demo), `MusicSeeder`, `DevSeeder`, `PoliticsSeeder` con `Profile` + `ProfileBlock`s propios de cada vertical y 3 proyectos demo por vertical.
- Layout público (header/footer), tokens de diseño (paper/ink/3 acentos, `@theme static`), tipografías self-host.
- **Home real**: pantalla oscura minimalista (`x-layouts.gate`) con el nombre y **solo tres botones** —Música, Desarrollo, Ciencia Política—, cada uno con el color característico de su sección y enlace a su landing.
- Landings de sección con su **"Sobre mí" propio** (`#sobre-mi`) + índice editorial de obras; sin `/sobre-mi` global.
- Tests: routes 200; Home con tres botones de sección y sin contenido ni consultas a bases; landings con perfil propio; aislamiento entre conexiones (un registro en `music` no aparece en `dev`); migraciones de las 4 bases.
- **Gate:** aprobar diseño de Home + las tres landings (con sus perfiles) antes de seguir.

## Etapa 2 — Música (`portfolio_music`)
- `/musica` con perfil de música + sub-filtros (`/musica/canciones`, `/produccion`, `/plugins`) por `kind`.
- Detalle de obra + `x-video-embed` YouTube click-to-load + `x-prose` Markdown.
- `downloadables` + `downloadable_project` en `portfolio_music`; endpoint `/descarga/{ulid}` con resolver en las 3 conexiones (solo música tiene archivos por ahora) y disk `local-private` (R2 real en etapa 6 vía `.env`).
- Tests: descarga requiere archivo publicado, 404 en borrador/ULID inexistente, embed render, perfil de música visible y aislado de otras bases.

## Etapa 3 — Desarrollo (`portfolio_dev`)
- `/desarrollo` con perfil de desarrollo + filtros (web / herramientas / arquitectura / automatización) por `kind`.
- Ficha destacada del **asistente de administración pública** (kind `assistant`: solo enlace externo, sin infraestructura ni datos).
- Stack en mono, mismos componentes con acento violeta.
- Tests: sección, ficha del asistente, aislamiento respecto de `portfolio_music`.

## Etapa 4 — Ciencia Política (`portfolio_politics`)
- Migración `writings` solo en `portfolio_politics` (informe / ensayo / artículo) + proyectos de política (`policy_project`, `research_line`) en `projects`.
- `/ciencia-politica` con perfil de política + listados editoriales (`/informes`, `/ensayos`, `/lineas`) y detalle unificado por slug (validación de unicidad entre `writings` y `projects`).
- PDFs vía `downloadables` de la base de política; `/descarga/{ulid}` ya los resuelve.
- Tests: publish/draft, PDF adjunto, slug único, perfil de política y aislamiento.

## Etapa 5 — Contacto + Backoffice (TALL puro)
- Formulario de contacto Livewire: validación, throttle, honeypot, mail + `contact_messages` en `core`.
- `/admin` propio con Livewire 4 + Blade + Tailwind (sin Filament, sin Flux): auth de un admin, gate `admin`.
- Por vertical (siempre contra su conexión): CRUD de obras (`projects`), publicaciones (solo política), descargables (upload + publicar), media (upload + `alt` obligatorio) y **editor del "Sobre mí"** (headline, summary, foto + bloques ordenables).
- Core: `/admin/settings` (home statement, email, GitHub, LinkedIn) y `/admin/contacts`.
- Tests: gate admin, validación de formularios, uploads, edición de bloques, aislamiento estricto por conexión en cada grupo del admin.

## Etapa 6 — Optimización + Despliegue
- SEO: meta/OG por contenido, sitemap, robots, JSON-LD, imágenes WebP + lazy.
- Performance: build optimizado, fonts subsets, sin librerías muertas.
- Accesibilidad: pass manual/axe (foco, contraste de acentos, landmarks, alt).
- R2 real: buckets `downloads` (privado) + `media` (público), prefijos por sección, `temporaryUrl`, smoke test de descarga.
- VPS: nginx + php-fpm 8.4 (con `pdo_pgsql`) + PostgreSQL con las 4 bases y roles separados (`*_app`), supervisor para queue, deploy script (`git pull`, migraciones por conexión, caches) y backups independientes por base.
- Tests de smoke de producción + checklist de go-live.

## Criterios de paso entre etapas
- `php artisan test` verde (Pest, PostgreSQL) · `npm run build` verde · sin warnings de Laravel Pint · aprobación de Pedro sobre lo visual de la etapa.
