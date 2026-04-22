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
  <title>Dashboard</title>
  <link rel="shortcut icon" href="assets/images/LOGO.png" type="image/x-icon">
  <link rel="stylesheet" href="php/dashboard/style/dashboard.css">
</head>

<body>
  <aside class="sidebar" role="navigation" aria-label="Menú lateral">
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

  <main class="main">
    <div class="hero">
      <h1 class="hero-title">
        Bienvenido<br><span><?php echo isset($nombre_user) ? htmlspecialchars($nombre_user) : 'Admin'; ?></span>
      </h1>
      <div class="hero-actions">
        <a class="btn primary" href="ver_usuarios.php">Gestionar Usuarios</a>
        <a class="btn secondary" href="ver_productos.php">Gestionar Productos</a>
      </div>
    </div>
  </main>

</body>

</html>