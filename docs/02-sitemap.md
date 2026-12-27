# 02 · Sitemap y navegación

## Mapa público

```
/                        Home (pantalla oscura, minimalista)
│                          solo el nombre + 3 botones de sección con su color característico
│
├── /musica              Música y producción            [naranja · base portfolio_music]
│   ├── #sobre-mi                    "Sobre mí" de música (perfil + bloques de esta base)
│   ├── /musica/canciones            Tracks con embed de YouTube (kind=track)
│   ├── /musica/produccion           Proyectos Reaper: grabación, mezcla, producción (kind=production)
│   ├── /musica/plugins              Plugins de audio desarrollados (kind=plugin)
│   └── /musica/{slug}               Detalle de obra (canción, proyecto, plugin)
│
├── /desarrollo          Desarrollo de software          [violeta · base portfolio_dev]
│   ├── #sobre-mi                    "Sobre mí" de desarrollo (perfil + bloques de esta base)
│   ├── /desarrollo/web              Proyectos web (kind=web_app)
│   ├── /desarrollo/herramientas     Plugins, tools, scripts propios (kind=tool)
│   ├── /desarrollo/arquitectura     Backend y arquitectura (kind=architecture)
│   ├── /desarrollo/automatizacion   Experimentos de automatización e IA (kind=experiment)
│   ├── /desarrollo/asistente-publicacion   Proyecto destacado (kind=assistant; solo ficha + enlace externo)
│   └── /desarrollo/{slug}           Detalle de proyecto
│
├── /ciencia-politica    Ciencia Política                [azul · base portfolio_politics]
│   ├── #sobre-mi                    "Sobre mí" de política (perfil + bloques de esta base)
│   ├── /ciencia-politica/informes   Informes de investigación (writings kind=report)
│   ├── /ciencia-politica/ensayos    Ensayos y artículos (writings kind=essay|article)
│   ├── /ciencia-politica/lineas     Líneas de investigación (projects kind=research_line)
│   └── /ciencia-politica/{slug}     Detalle de publicación o proyecto de política
│
├── /contacto            Contacto + formulario           [neutro · escribe en core]
│
├── /descarga/{ulid}     Endpoint de descarga protegida (no indexable, 302 → R2 firmado)
└── /sitemap.xml · /robots.txt
```

**No existe `/sobre-mi` global.** Cada vertical tiene su propio "Sobre mí" (ancla `#sobre-mi` en su landing), redactado con su voz y guardado en su propia base. La Home no muestra perfiles ni obras: solo los tres botones que llevan a cada landing.

## Backoffice (`/admin`, TALL puro, no indexable, auth)

```
/admin                              Dashboard: conteos por vertical + mensajes sin leer
├── /admin/settings                 Ajustes del sitio (core): email, GitHub, LinkedIn
├── /admin/contacts                 Bandeja de contact_messages (core)
│
├── /admin/music                    [conexión music]
│   ├── /admin/music/projects       CRUD de obras (track / production / plugin)
│   ├── /admin/music/profile        Editor del "Sobre mí" de música (perfil + bloques ordenables)
│   ├── /admin/music/downloads      Descargables (upload a R2/local, publicar)
│   └── /admin/music/media          Biblioteca de imágenes (alt obligatorio)
│
├── /admin/dev                      [conexión dev]
│   ├── /admin/dev/projects · /profile · /downloads · /media
│
└── /admin/politics                 [conexión politics]
    ├── /admin/politics/writings    CRUD de informes/ensayos/artículos
    ├── /admin/politics/projects    CRUD de proyectos/líneas de política
    └── /admin/politics/profile · /downloads · /media
```

- Cada grupo del admin opera **solo** contra la base de su vertical. No hay vistas que mezclen registros de dos negocios.
- Los componentes Livewire (tabla, formulario, uploader, editor de bloques, orden) son los mismos para las tres verticales, parametrizados por `Section`.

## Reglas de navegación

- **Header fijo en landings:** marca `Pedro Cuomo Ghio` como texto plano (no enlaza al Home) + navegación con **solo las subsecciones de la sección actual** (`Inicio` + subsecciones). No se muestran enlaces a las otras secciones. El ítem activo va en `--accent-text` con subrayado.
- **Subsecciones:** cada landing tiene su propia página filtrada por `kind`: Música (`/canciones`, `/produccion`, `/plugins`), Desarrollo (`/web`, `/herramientas`, `/arquitectura`, `/automatizacion`, `/asistente-publicacion`), Ciencia Política (`/informes`, `/ensayos`, `/lineas`; informes/ensayos salen de `writings`, líneas de `projects`).
- **Fondo oscuro en todo el sitio.** Un acento por página: naranja (`#C2410C`) en música, violeta (`#6D28D9`) en desarrollo, azul (`#1D4ED8`) en política, aplicado en la banda "Sobre mí", footer, bordes, kickers (`--accent-text`) e iconos. La Home es la excepción donde los tres colores conviven en las tres baldosas.
- **Footer:** contacto + crédito `2026 · Hecho por Pedro Cuomo Ghio · GitHub` con enlace a `github.com/piedracobalto/portfolio-personal`.
- **Landing de sección = "Sobre mí" + índice de obras.** Arriba va el perfil propio de la sección (headline, summary, foto y bloques atómicos), debajo el índice editorial de obras con sub-filtros. El ancla `#sobre-mi` permite enlazar directo a esa parte.
- Los sub-filtros (`/musica/plugins`, etc.) son filtros con URL canónica, no tablas separadas; aceptan `?tipo=` cuando aporte.
- Todo detalle de obra ofrece: body, links (YouTube/GitHub), descargables asociados y anterior/siguiente dentro de la misma sección y base.
- **Home**: pantalla oscura con el nombre y **solo tres botones** (Música, Desarrollo, Ciencia Política), cada uno con el color característico de su sección y enlace a su landing. Sin header, footer, perfiles, destacados ni formulario.
- Los enlaces entre secciones existen solo a nivel de navegación; el contenido de una vertical nunca se lista dentro de otra.

## Contenido por sección

| Sección | Base | "Sobre mí" (perfil + bloques) | Tipos de contenido | Descargables típicos |
|---|---|---|---|---|
| Música | `portfolio_music` | trayectoria, proceso en Reaper, gear, plugins propios | tracks (YouTube), proyectos de producción, plugins | presets Reaper, docs de plugins, stems |
| Desarrollo | `portfolio_dev` | enfoque, stack, herramientas, automatización/IA, nota del asistente externo | proyectos web, tools, arquitectura, experimentos, asistente (enlace externo) | binarios/docs de plugins y tools |
| Ciencia Política | `portfolio_politics` | formación, líneas (tecnología, Estado, IA), publicaciones, método | informes, ensayos/artículos (`writings`), proyectos y líneas (`projects`) | PDFs de informes/ensayos |
