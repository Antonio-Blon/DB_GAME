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
    <title>Ver Productos</title>
    <link rel="stylesheet" href="php/dashboard/style/ver_productos.css">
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
        <h1>Productos Disponibles</h1>
        <table>
            <tr>
                <th>Plataforma</th>
                <th>Nombre del Juego</th>
                <th>Precio</th>
                <th>Imagen</th>
                <th>Estado</th>
            </tr>
            <?php
            $sql = "SELECT * FROM juegos";
            $resultado = mysqli_query($conexion, $sql);
            while ($dato = mysqli_fetch_array($resultado, MYSQLI_ASSOC)) {
                echo "<tr>";
                echo "<td>" . $dato['Plataforma'] . "</td>";
                echo "<td>" . $dato['nombre_producto'] . "</td>";
                echo "<td>" . $dato['precio'] . "</td>";
                ?>
                <td><img width="100" src="<?php echo "recursos/" . $dato['imagen_url']; ?>" alt="Producto Imagen"> </td>
                <?php
                echo "<td>" . $dato['estado'] . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</body>

</html>