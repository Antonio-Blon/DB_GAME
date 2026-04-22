<?php
require('php/conexion.php');
session_start();
if (isset($_SESSION['user_sesion'])) {
    $nombre_user = $_SESSION['user_sesion']['nombre'];
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Registrar Usuario</title>
    <link rel="stylesheet" href="php/dashboard/style/asd.css">
    <link rel="shortcut icon" href="assets/images/LOGO.png" type="image/x-icon">
</head>

<body>
    <aside class="sidebar">
        <div class="brand">Panel Admin</div>
        <nav>
            <a href="dashboard.php" class="active">Inicio</a>
            <a href="registrar_usuarios.php">Registrar Usuario</a>
            <a href="ver_usuarios.php">Ver Usuarios</a>
            <a href="registrar_productos.php">Registrar Producto</a>
            <a href="ver_productos.php">Ver Productos</a>
        </nav>
        <div class="sidebar-footer">
            <form action="php/cerrar.php" method="post">
                <button class="btn-logout">Cerrar sesión</button>
            </form>
        </div>
    </aside>

    <div class="content">
        <h1>Registrar Usuario</h1>

        <form action="php/dashboard/dashUser.php" method="POST" class="formUser">
            <div class="card">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nom" placeholder="Usuario">
            </div>
            <div class="card">
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" placeholder="Correo Electrónico">
            </div>
            <div class="card">
                <label for="pass">Contraseña:</label>
                <input type="password" id="pass" name="pass" placeholder="Contraseña">
            </div>
            <div class="card">
                <label for="roles">Rol:</label>
                <select name="rol" id="roles">
                    <option>Seleccione un rol</option>
                    <option value="cliente">Cliente</option>
                    <option value="cajero">Cajero</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>
            <button type="submit" class="btn-registrar">Registrar</button>
        </form>
    </div>
</body>

</html>