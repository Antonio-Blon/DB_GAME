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
    <title>Ver Usuarios</title>
    <link rel="stylesheet" href="php/dashboard/style/ver_usuarios.css">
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
        <h1>Usuarios Registrados</h1>
        <table>
            <thead>
                <tr>
                    <th>ID Usuario</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Contraseña</th>
                    <th>Rol</th>
                    <th>Opciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM usuarios";
                $resultado = mysqli_query($conexion, $sql);
                while ($dato = mysqli_fetch_array($resultado, MYSQLI_ASSOC)) {
                    echo "<tr>";
                    echo "<td>" . $dato['id_usuario'] . "</td>";
                    echo "<td>" . $dato['nombre'] . "</td>";
                    echo "<td>" . $dato['correo'] . "</td>";
                    echo "<td>" . $dato['pass'] . "</td>";
                    echo "<td>" . $dato['roles'] . "</td>";
                    echo "<td>  
                        <button type='button' data-nombre ='" . $dato['nombre'] . "' data-correo ='" . $dato['correo'] . "' data-pass ='" . $dato['pass'] . "' data-rol='" . $dato['roles'] . " data-id-user='" . $dato['id_usuario'] . "' id='btnEditar' class='boton edit'>Editar</button>
                        <button type ='button' data-id-user='" . $dato['id_usuario'] . "' id='btnEliminar'class= 'boton delete'>Eliminar</button>
                        </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <script src="php/dashboard/ajax.js"></script>

</body>

</html>