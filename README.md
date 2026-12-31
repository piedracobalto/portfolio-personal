# Sitio personal — Pedro Cuomo Ghio

Portfolio profesional unificado: música/producción · desarrollo de software · ciencia política.

**Estado: Etapa 1 implementada (esqueleto multi-base + Home oscura con tres baldosas de sección + landings oscuras con "Sobre mí" por sección y navegación por subsecciones). Pendiente: aprobación para Etapa 2 (Música).**

## Cómo levantarlo (Docker / Laravel Sail)

Requisitos: Docker Desktop encendido (contexto `desktop-linux`), Node 22+, PHP 8.4+ con Composer para scripts del host.

```bash
docker compose up -d --build     # app PHP 8.4 (Sail) + PostgreSQL 18
composer db:migrate              # migra core, music, dev y politics (dentro del contenedor)
composer db:seed                 # perfiles demo por sección + proyectos + settings + admin demo
npm install && npm run build
```

- App: `http://localhost:8000`
- En Windows el wrapper `sail` solo funciona dentro de WSL; se usa `docker compose` directamente sobre el mismo `compose.yaml` de Sail.
- El contenedor `pgsql` crea las 8 bases (4 dev + 4 test) desde `docker/postgres/init/01-databases.sql` la primera vez.
- Tests: `composer test` (Pest dentro del contenedor, contra las bases `*_test` de PostgreSQL).

## Documentación

| Documento | Contenido |
|---|---|
| [docs/01-arquitectura.md](docs/01-arquitectura.md) | Stack, topología, 4 bases PostgreSQL, Sail/Docker, R2, admin TALL, riesgos |
| [docs/02-sitemap.md](docs/02-sitemap.md) | Mapa público + backoffice por vertical |
| [docs/03-modelo-de-datos.md](docs/03-modelo-de-datos.md) | Esquema por base, "Sobre mí" atomizado, resolución entre bases |
| [docs/04-diseno.md](docs/04-diseno.md) | Identidad visual "editorial técnico", tokens, perfiles por sección |
| [docs/05-plan-por-etapas.md](docs/05-plan-por-etapas.md) | Plan de 6 etapas con gates |
| [AGENTS.md](AGENTS.md) | Convenciones y líneas rojas para agentes/collaborators |

## Decisiones vigentes (v2, 2026-12-27)

- **Stack:** Laravel 13 · Livewire 4 · Tailwind 4 · Alpine mínimo. Backoffice `/admin` en **TALL puro**, sin Filament ni Flux.
- **PostgreSQL en todos los entornos** (dev, tests, prod), sin SQLite. **4 bases separadas:** `portfolio_core` (auth/sistema/settings/contacto) + `portfolio_music` + `portfolio_dev` + `portfolio_politics`. Sin JOINs ni FKs entre bases.
- **"Sobre mí" por sección:** cada vertical tiene su propio perfil atomizado (`profiles` + `profile_blocks`) en su base; no hay biografía general. Se muestra en la landing de cada sección; la Home solo enlaza las tres.
- **Descargables:** R2 privado (prefijo por sección), siempre vía `/descarga/{ulid}` → URL firmada de 5 min.
- **Bilingüe ES/EN:** español por defecto sin prefijo y inglés bajo `/en` (mismas rutas y slugs). Textos en `lang/{es,en}/`, selector ES/EN en Home y header, contenido con columnas `*_en` y fallback al español; errores también traducidos.
- **Blog por sección:** cada vertical tiene su tabla `posts` con temas propios (programación, IA, ciberseguridad, producción, teoría política, etc.). Público en `/{seccion}/blog` y `/{seccion}/blog/{slug}` (ES/EN), con filtro por tema y entradas de ejemplo.
- **Backoffice `/admin`:** `/admin` muestra el login (usuario `administrador-pedro-cuomo-ghio`; credenciales definidas en la migración core y en el archivo local ignorado `.admin-credentials.md`) y el dashboard. Controla las tres secciones: CRUD por cada subsección (obras, publicaciones, blog), editor del “Sobre mí” con bloques ordenables, **footer y contacto por sección**, **descargables** (servidos por `/descarga/{ulid}`) y **media** con `alt` obligatorio; más ajustes globales y bandeja de contacto en `core`.
- **Colores por sección:** naranja `#C2410C` música · violeta `#6D28D9` desarrollo · azul `#1D4ED8` política. Todo el sitio es oscuro (`#16151A` con texto papel): la Home tiene una intro de carga animada, tres caminos a pantalla completa (paneles con fondo oscuro del color de su sección, motivo gráfico propio, icono, tipografía característica; hover/focus expande el panel, barre el color pleno y revela contenido animado con las subsecciones — waveform, consola o mesa redonda en rosca con seis personas de colores—) y transiciones temáticas al entrar: ondas y conexiones en Música, terminal en Desarrollo, recorrido por recintos (antesala → pasillo → lobby) y mesa redonda en rosca (seis personas de colores distintos y acuerdo central) en Ciencia Política; las landings usan fondo oscuro con banda "Sobre mí" y footer teñidos con el acento de la sección, y cada una tiene layout propio: Música (paleta terracota/ámbar/crema más luminosa, vinilo girando, waveforms vivas, cadena de producción y Repertorio sobre papel crema claro), Desarrollo (ventana de terminal, prompts, tags de código y conexión de red animada con paquetes y ping) y Ciencia Política (resumen con capitular, numerales romanos, Times/Verdana, hemiciclo animado y ficha de investigación). El header de cada landing muestra solo las subsecciones de esa sección y la marca no enlaza al Home; el footer también es propio de cada disciplina (contacto y bajada solo sobre ese tópico).
- **Tipografía por sección:** Música creativa (Instrument Serif + Instrument Sans) · Desarrollo consola (JetBrains Mono en todo, prefijos `$`, `>`, `//`) · Ciencia Política académica (Times New Roman + Verdana para etiquetas). La Home usa la tipografía de cada sección en su botón.
- El asistente de administración pública (Hermes + OpenCode Go) vive en otro dominio: solo ficha y enlace.
