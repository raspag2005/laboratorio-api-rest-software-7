<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once 'config/config.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$headers = getallheaders();

if (!isset($headers['Authorization'])) {
    http_response_code(401);
    exit('Token requerido');
}

$token = str_replace(
    'Bearer ',
    '',
    $headers['Authorization']
);

try {

    $decoded = JWT::decode(
        $token,
        new Key(JWT_SECRET_KEY, 'HS256')
    );

    header('Content-Type: application/json');

    echo json_encode([
        'mensaje' => 'Acceso permitido',
        'usuario' => $decoded->usuario,
        'rol' => $decoded->rol
    ]);

} catch (Exception $e) {

    http_response_code(401);

    echo json_encode([
        'error' => 'Token inválido'
    ]);
}