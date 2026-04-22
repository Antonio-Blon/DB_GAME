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
    <title>Registrar Producto</title>
    <link rel="stylesheet" href="php/dashboard/style/sadadsa.css">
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
        <h1>Registro Producto | Principal</h1>

        <form action="php/dashboard/producto_registro.php" method="POST" enctype="multipart/form-data" class="formUser">

            <div class="card">
                <label for="idcate">Categoria del Producto:</label>
                <?php
                $sql = "SELECT * FROM plataforma;";
                $resultado = mysqli_query($conexion, $sql);
                echo "<select name='ctp' id='idcate'>";
                while ($dato = mysqli_fetch_array($resultado, MYSQLI_ASSOC)) {
                    ?>
                    <option value="<?php echo $dato['id_plataforma'] ?>">
                        <?php echo $dato['nombre_plataforma'] ?>
                    </option>
                    <?php
                }
                echo "</select>";
                ?>
            </div>

            <div class="card">
                <label for="np">Nombre del producto:</label>
                <input type="text" name="nombreP" id="np" placeholder="Escribe el nombre del producto">
            </div>

            <div class="card">
                <label for="pr">Precio:</label>
                <input type="number" name="precio" id="pr" placeholder="Escribe el precio del producto" step="0.01">
            </div>

            <div class="card">
                <label for="imagen_url">Imagen:</label>
                <input id="imgFile" name="img_url" type="file" accept="image/*">
                <img id="visual" src="" alt="Imagen representativa" style="width:100px; display:none">
            </div>
            <div class="card">
                <label for="status">Estado:</label>
                <select name="estado" id="status">
                    <option value="Disponible">Disponible</option>
                    <option value="No Disponible">No Disponible</option>
                    <option value="Agotado">Agotado</option>
                </select>
            </div>

            <button type="submit" class="btn-registrar">Registrar</button>
        </form>
    </div>

</body>

</html>