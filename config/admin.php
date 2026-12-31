<?php

return [
    /*
     * Única cuenta con acceso al backoffice. El gate `admin` compara el
     * username del usuario autenticado contra este valor.
     */
    'username' => env('ADMIN_USERNAME', 'administrador-pedro-cuomo-ghio'),
    'email' => env('ADMIN_EMAIL', 'admin@portfolio.test'),
    'name' => env('ADMIN_NAME', 'Pedro Cuomo Ghio'),

    /*
     * Contraseña inicial que usa la migración que crea/actualiza al admin.
     * En producción debe definirse por entorno antes de migrar; si falta,
     * se genera una aleatoria (nunca una clave conocida dentro del repo).
     */
    'initial_password' => env('ADMIN_INITIAL_PASSWORD'),
];
