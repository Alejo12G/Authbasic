<?php
session_start();
require_once('Rutas.php');

$mensaje = "";
$tipo_mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rutas = new Rutas();

    // Recolectar y sanitizar datos
    $datos = [
        "nombre"     => htmlspecialchars($_POST["nombre"]),
        "email"      => filter_var($_POST["email"], FILTER_SANITIZE_EMAIL),
        "telefono"   => htmlspecialchars($_POST["telefono"]),
        "direccion"  => htmlspecialchars($_POST["direccion"]),
        "rol"        => $_POST["rol"],
        "contrasena" => $_POST["contrasena"]
    ];

    $data = json_encode($datos);

    $url = $rutas->getRegisterApiUrl();
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);

    $res = curl_exec($ch);
    $curl_error = curl_error($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($res === false) {
        $mensaje = "Error de conexión con la API: " . $curl_error;
        $tipo_mensaje = "error";
    } else {
        $response = json_decode($res, true);
        if ($http_code == 201 || (isset($response['status']) && $response['status'] == 'success')) {
            $mensaje = "Usuario registrado con éxito. Ya puedes iniciar sesión.";
            $tipo_mensaje = "success";
        } else {
            // Si no es JSON o hay error, mostramos el mensaje de la API o la respuesta cruda del servidor
            $mensaje = $response['message'] ?? "Error del servidor (Código $http_code). Respuesta: " . strip_tags($res);
            $tipo_mensaje = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { width: 350px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; margin-top: 20px; background-color: #28a745; color: white; border: none; cursor: pointer; }
        .msg { padding: 10px; margin-bottom: 10px; border-radius: 3px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Nuevo Registro</h2>
        <?php if ($mensaje): ?>
            <div class="msg <?= $tipo_mensaje ?>"><?= $mensaje ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Nombre Completo:</label>
            <input type="text" name="nombre" required>
            <label>Email:</label>
            <input type="email" name="email" required>
            <label>Teléfono:</label>
            <input type="text" name="telefono" required>
            <label>Dirección (Opcional):</label>
            <input type="text" name="direccion">
            <label>Rol:</label>
            <select name="rol" required>
                <option value="cliente">Cliente</option>
                <option value="veterinario">Veterinario</option>
                <option value="administrador">Administrador</option>
            </select>
            <label>Contraseña:</label>
            <input type="password" name="contrasena" required minlength="6">
            <button type="submit">Registrar Usuario</button>
        </form>
        <p style="text-align: center; margin-top: 15px;">
            <a href="login.php">Volver al Login</a>
        </p>
    </div>
</body>
</html>