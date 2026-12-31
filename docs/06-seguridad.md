# 06 · Seguridad

## Backoffice (`/admin`) y bandeja de contacto

- **Acceso:** todas las rutas de gestión están dentro de `auth` + `can:admin`. El gate `admin` (en `AppServiceProvider`) solo deja pasar al username configurado en `config/admin.php` (`ADMIN_USERNAME`, por defecto `administrador-pedro-cuomo-ghio`). Cualquier otro usuario autenticado recibe 403 también en `GET /admin`.
- **Credenciales:** no hay contraseñas escritas en el repo. La migración que crea/actualiza al admin usa `ADMIN_INITIAL_PASSWORD`; si no está definida, genera una contraseña aleatoria. En local el valor vive en `.env` (ignorado por git) y las credenciales en `.admin-credentials.md` (también ignorado). En producción hay que definir `ADMIN_INITIAL_PASSWORD` y `ADMIN_EMAIL` antes de migrar, y rotar la clave si el entorno se compartió.
- **Login:** validación estricta de `login`/`password`, comparación de hash con tiempo constante (hash dummy si el usuario no existe), `RateLimiter` con dos límites: 5 intentos fallidos por usuario+IP y 15 por IP (para frenar password spraying rotando usuarios), y regeneración de sesión al ingresar. El logout invalida la sesión y regenera el token CSRF.
- **CSRF y métodos:** todas las mutaciones del admin usan `POST`/`PUT`/`DELETE` con `@csrf`, incluida la bandeja de contacto (`toggle` y `destroy`). Las rutas de contacto exigen `{message}` numérico (`whereNumber`).
- **Entrada y salida:** `SanitizeAdminInput` limpia todo el input del admin (quita HTML salvo Markdown, elimina bytes de control); las vistas Blade escapan con `{{ }}` y los mensajes de contacto maliciosos (`<script>`, `<img onerror>`) se muestran como texto. El `mailto:` solo se genera si el email pasa `FILTER_VALIDATE_EMAIL`.
- **Cabeceras (`SecurityHeaders`, global):** `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy` restrictiva y `Strict-Transport-Security` sobre HTTPS. En `/admin` además: `Cache-Control: no-store` (los mensajes no quedan en caché), `X-Robots-Tag: noindex, nofollow` y, fuera de local, `Content-Security-Policy` estricta (`script-src 'self'`, `frame-ancestors 'none'`, `base-uri 'self'`, `form-action 'self'`). Los `confirm()` inline se movieron a `resources/js/admin.js` para no necesitar `unsafe-inline` en scripts.
- **Sesiones:** en producción usar `APP_DEBUG=false`, `SESSION_ENCRYPT=true` y `SESSION_SECURE_COOKIE=true` (ver `.env.example`). PostgreSQL con roles separados por base (etapa 6).
- **Bandeja de contacto:** listado paginado (50 por página) para evitar cargas desmedidas si llega spam.

## Formulario público de contacto (etapa 5, pendiente)

Cuando se implemente debe cumplir: CSRF, `RateLimiter` por IP, honeypot, validación de longitud/email (`max:255`, cuerpo con tope), guardar en `contact_messages` de `core`, escapar siempre al mostrar y armar el mail con Mailable (nunca headers crudos) para evitar inyección de cabeceras.

## Tests

`tests/Feature/AdminSecurityTest.php`: sanitización, throttling por usuario y por IP, gate de admin único, 403/redirect de invitados e intrusos, escape de mensajes y cabeceras de seguridad.
