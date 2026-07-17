<?php

header('Content-Type: application/json');

require_once __DIR__ . '/seguridad.php';

// Si el token es válido, seguridad.php define:
// $usuario_autenticado

echo json_encode([
    'success' => true,
    'mensaje' => 'Acceso autorizado',
    'usuario' => $usuario_autenticado->usuario ?? null,
    'rol' => $usuario_autenticado->rol ?? null,
    'data' => [
        [
            'id' => 1,
            'nombre' => 'Cliente A'
        ],
        [
            'id' => 2,
            'nombre' => 'Cliente B'
        ],
        [
            'id' => 3,
            'nombre' => 'Cliente C'
        ]
    ]
]);