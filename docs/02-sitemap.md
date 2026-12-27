# 02 · Sitemap y navegación

## Mapa público

```
/                        Home (neutro)
│                          nombre + frase editorial + 3 accesos con el perfil propio de cada sección
│                          + destacados de las 3 bases + CTA contacto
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

**No existe `/sobre-mi` global.** Cada vertical tiene su propio "Sobre mí" (ancla `#sobre-mi` en su landing), redactado con su voz y guardado en su propia base. La Home no muestra una biografía general: muestra los tres perfiles con su `headline` + `summary` propios.

## Backoffice (`/admin`, TALL puro, no indexable, auth)

```
/admin                              Dashboard: conteos por vertical + mensajes sin leer
├── /admin/settings                 Ajustes del sitio (core): home_statement, email, GitHub, LinkedIn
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

- **Header fijo**: nombre · Música · Desarrollo · Ciencia Política · Contacto. El ítem activo toma el color de su sección.
- **Un acento por página**: naranja (`#C2410C`) en música, violeta (`#6D28D9`) en desarrollo, azul (`#1D4ED8`) en política; Home y Contacto son neutros (tinta sobre papel) y solo dejan ver cada color en los accesos a las secciones.
- **Landing de sección = "Sobre mí" + índice de obras.** Arriba va el perfil propio de la sección (headline, summary, foto y bloques atómicos), debajo el índice editorial de obras con sub-filtros. El ancla `#sobre-mi` permite enlazar directo a esa parte.
- Los sub-filtros (`/musica/plugins`, etc.) son filtros con URL canónica, no tablas separadas; aceptan `?tipo=` cuando aporte.
- Todo detalle de obra ofrece: body, links (YouTube/GitHub), descargables asociados y anterior/siguiente dentro de la misma sección y base.
- **Home**: hero compacto + **tres portales de sección** ("Elegí por dónde entrar": nombre de la sección, `headline`/`summary` de su perfil, tipos de contenido y entrada) + 4–6 destacados (`is_featured`, máx. 2 por vertical) + CTA contacto. Sin biografía general.
- Los enlaces entre secciones existen solo a nivel de navegación; el contenido de una vertical nunca se lista dentro de otra.

## Contenido por sección

| Sección | Base | "Sobre mí" (perfil + bloques) | Tipos de contenido | Descargables típicos |
|---|---|---|---|---|
| Música | `portfolio_music` | trayectoria, proceso en Reaper, gear, plugins propios | tracks (YouTube), proyectos de producción, plugins | presets Reaper, docs de plugins, stems |
| Desarrollo | `portfolio_dev` | enfoque, stack, herramientas, automatización/IA, nota del asistente externo | proyectos web, tools, arquitectura, experimentos, asistente (enlace externo) | binarios/docs de plugins y tools |
| Ciencia Política | `portfolio_politics` | formación, líneas (tecnología, Estado, IA), publicaciones, método | informes, ensayos/artículos (`writings`), proyectos y líneas (`projects`) | PDFs de informes/ensayos |
