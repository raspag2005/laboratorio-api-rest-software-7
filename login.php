<?php

header('Content-Type: application/json');

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';

use Firebase\JWT\JWT;

// 🔎 Leer usuario guardado
if (!file_exists("user.json")) {
    http_response_code(500);
    echo json_encode(["error" => "No existe usuario registrado"]);
    exit;
}

$userData = json_decode(file_get_contents("user.json"), true);

// Datos enviados
$usuario = $_POST['usuario'] ?? '';
$clave = $_POST['clave'] ?? '';

// 🔐 Validación real
if (
    $usuario === $userData["usuario"] &&
    password_verify($clave, $userData["password"])
) {

    $payload = [
        'iss' => 'mi-api',
        'iat' => time(),
        'exp' => time() + 3600,
        'data' => [
            'usuario' => $usuario,
            'rol' => 'admin'
        ]
    ];

    $token = JWT::encode(
        $payload,
        JWT_SECRET_KEY,
        'HS256'
    );

    echo json_encode([
        "success" => true,
        "token" => $token
    ]);

} else {

    http_response_code(401);

    echo json_encode([
        "success" => false,
        "error" => "Credenciales inválidas"
    ]);
}