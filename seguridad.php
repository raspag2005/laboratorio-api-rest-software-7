<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// Obtener encabezados HTTP
$headers = [];

if (function_exists('getallheaders')) {
    $headers = getallheaders();
}

// Buscar Authorization
$authorization = '';

if (isset($headers['Authorization'])) {
    $authorization = $headers['Authorization'];
} elseif (isset($headers['authorization'])) {
    $authorization = $headers['authorization'];
} elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
    $authorization = $_SERVER['HTTP_AUTHORIZATION'];
}

// Validar existencia del token Bearer
if (
    empty($authorization) ||
    !preg_match('/Bearer\s(\S+)/', $authorization, $matches)
) {
    http_response_code(401);

    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'Token no suministrado'
    ]);

    exit;
}

$token = $matches[1];

try {

    $decoded = JWT::decode(
        $token,
        new Key(JWT_SECRET_KEY, 'HS256')
    );

    // Datos del usuario autenticado
    $usuario_autenticado = $decoded->data;

} catch (\Firebase\JWT\ExpiredException $e) {

    http_response_code(401);

    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'Token expirado'
    ]);

    exit;

} catch (\Firebase\JWT\SignatureInvalidException $e) {

    http_response_code(401);

    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'Firma inválida'
    ]);

    exit;

} catch (\Exception $e) {

    http_response_code(401);

    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'Token inválido'
    ]);

    exit;
}
?>