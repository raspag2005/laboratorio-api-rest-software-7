<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    $hash = password_hash($password, PASSWORD_BCRYPT);

    $data = [
        "usuario" => $usuario,
        "password" => $hash
    ];

    file_put_contents("user.json", json_encode($data));

    $message = "Usuario creado correctamente";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 500px;">

    <div class="card shadow">
        <div class="card-body">

            <h3 class="text-center mb-4">Crear cuenta</h3>

            <?php if ($message): ?>
                <div class="alert alert-success"><?= $message ?></div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input type="text" name="usuario" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-success w-100">Registrar</button>

            </form>

            <div class="text-center mt-3">
                <a href="login.html">¿Ya tienes cuenta? Inicia sesión</a>
            </div>

        </div>
    </div>

</div>

</body>
</html>