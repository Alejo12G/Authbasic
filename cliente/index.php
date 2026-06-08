<?php
session_start();
require_once "Rutas.php";
$rutas = new Rutas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Veterinaria</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; margin: 0; padding: 20px; }
        .navbar { background: #343a40; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; border-radius: 8px; margin-bottom: 20px; }
        .navbar a { color: #ffc107; text-decoration: none; font-weight: bold; }
        .container { max-width: 800px; margin: 0 auto; }
        .card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .profile-header { border-bottom: 2px solid #eee; padding-bottom: 1rem; margin-bottom: 1rem; }
        .data-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #fafafa; }
        .label { font-weight: bold; color: #555; }
        .value { color: #333; }
        .badge { background: #28a745; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; text-transform: uppercase; }
    </style>
</head>
<body>
    <div class="container">
        <?php 
        // Verificamos que existan los datos esenciales en la sesión
        if (isset($_SESSION['usuario'], $_SESSION['rol'], $_SESSION['token'])) : ?>
            <div class="navbar">
                <span>Sistema Veterinaria</span>
                <a href="logout.php">Cerrar Sesión</a>
            </div>

            <div class="card">
                <div class="profile-header">
                    <h2>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']) ?></h2>
                    <span class="badge"><?= htmlspecialchars($_SESSION['rol']) ?></span>
                </div>
                
                <div class="data-row">
                    <span class="label">Correo:</span>
                    <span class="value"><?= htmlspecialchars($_SESSION['email'] ?? 'No disponible') ?></span>
                </div>
                <div class="data-row">
                    <span class="label">Fecha de Registro:</span>
                    <span class="value">
                        <?php 
                        $fecha = $_SESSION['fecha_registro'] ?? null;
                        echo $fecha ? date("d/m/Y H:i", strtotime($fecha)) : 'Fecha no disponible'; 
                        ?>
                    </span>
                </div>
                <div class="data-row">
                    <span class="label">Estado de Cuenta:</span>
                    <span class="value" style="color: green;">● Activa</span>
                </div>
            </div>
        <?php else : ?>
            <div class="card" style="text-align: center;">
                <h1>Acceso Denegado</h1>
                <p>Debes iniciar sesión para ver esta página.</p>
                <a href="login.php">Ir al Login</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
