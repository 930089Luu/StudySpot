<?php
/*
 * Pruebas de requisitos no funcionales de seguridad (NF08 del Sprint 1):
 * las consultas usan sentencias preparadas, así que un intento de inyección SQL no entra.
 * Se comprueba también que el inicio de sesión legítimo sigue funcionando (si no, el test daría
 * PASS aunque el login rechazara a todo el mundo).
 */
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../src/Usuarios/auth.php';
require_once __DIR__ . '/../src/Usuarios/usuarios.php';

return function (PDO $pdo): array {
    return [
        ['T145', 'NF08: intentos de inyección SQL en el inicio de sesión no devuelven ningún usuario; el login legítimo sí',
            function () use ($pdo): bool {
                $email = crearEmailPrueba('unizar.es');
                $clave = 'clave-segura-123';
                registrarUsuario($pdo, 'Inyeccion', $email, $clave, $clave);
                $ataques = [
                    ["' OR '1'='1", 'cualquiera'],
                    ["{$email}' --", 'cualquiera'],
                    [$email, "' OR '1'='1"],
                ];
                foreach ($ataques as [$correo, $contrasena]) {
                    if (!empty(autenticarUsuario($pdo, $correo, $contrasena))) {
                        return false;
                    }
                }
                return !empty(autenticarUsuario($pdo, $email, $clave));
            }],
    ];
};
