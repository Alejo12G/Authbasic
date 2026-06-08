<?php
session_start();
require_once('Rutas.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rutas = new Rutas();

    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $contrasena = $_POST["contrasena"];
    $data = json_encode(["email" => $email, "contrasena" => $contrasena]);

    $ch = curl_init($rutas->getloginApiUrl());
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);

    $res = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);

    if ($res === false) {
        $error = "Error de conexión (cURL): " . $curl_error;
    } else {
        $response = json_decode($res, true);
        if ($response && isset($response['message']['token'])) {
            $_SESSION["usuario"] = $response['message']['user']['nombre'];
            $_SESSION["email"] = $response['message']['user']['email'];
            $_SESSION["rol"] = $response['message']['user']['rol'];
            $_SESSION["fecha_registro"] = $response['message']['user']['fecha_registro'];
            $_SESSION["token"] = $response['message']['token'];
            
            header("Location: index.php");
            exit;
        } else {
            // Si no es JSON o no hay token, mostramos el mensaje de la API o la respuesta cruda para saber qué falló
            $error = $response['message'] ?? "Error del servidor (Código $http_code). Respuesta: " . strip_tags($res);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Veterinaria</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 350px; }
        h2 { text-align: center; color: #333; margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 5px; color: #666; font-size: 0.9rem; }
        input { width: 100%; padding: 10px; margin-bottom: 1rem; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #007bff; border: none; color: white; border-radius: 5px; cursor: pointer; font-size: 1rem; transition: background 0.3s; }
        button:hover { background-color: #0056b3; }
        .error-msg { color: #d9534f; background: #f2dede; padding: 10px; border-radius: 5px; font-size: 0.85rem; margin-bottom: 1rem; border: 1px solid #ebccd1; }
        .footer-links { text-align: center; margin-top: 1rem; font-size: 0.9rem; }
        .footer-links a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Bienvenido</h2>
        <?php if (isset($error)): ?>
            <div class="error-msg"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <label>Correo Electrónico</label>
            <input type="email" name="email" placeholder="ejemplo@correo.com" required>
            <label>Contraseña</label>
            <input type="password" name="contrasena" placeholder="******" required>
            <button type="submit">Ingresar al Sistema</button>
        </form>
        <div class="footer-links">
            <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
        </div>
    </div>
</body>
</html>
