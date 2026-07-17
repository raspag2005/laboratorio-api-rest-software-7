<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once 'config/config.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function validarJWT()
{
    $headers = getallheaders();

    if (!isset($headers['Authorization'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Token requerido']);
        exit;
    }

    $token = str_replace(
        'Bearer ',
        '',
        $headers['Authorization']
    );

    try {

        return JWT::decode(
            $token,
            new Key(JWT_SECRET_KEY, 'HS256')
        );

    } catch (Exception $e) {

        http_response_code(401);

        echo json_encode([
            'error' => 'Token inválido o expirado'
        ]);

        exit;
    }
}