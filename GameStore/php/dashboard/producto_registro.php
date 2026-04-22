<?php //inicio
session_start();
require '../conexion.php';
$cat_pro = $_POST['ctp'];
$nomp = $_POST['nombreP'];
$precio = $_POST['precio'];
$img = $_FILES['img_url'];
$estado = $_POST['estado'];
$id_user = $_SESSION['user_sesion']['id_usuario'];

//Subir imagen en la carpeta local
$extension = pathinfo($img['name'], PATHINFO_EXTENSION);
$nombre_unico = uniqid() . '.' . $extension;
$ruta = '../../recursos/' . $nombre_unico;
move_uploaded_file($img['tmp_name'], $ruta);

//Insertar en la base de datos
$sql = "INSERT INTO 
        juegos(Plataforma,
                    nombre_producto,
                    precio,
                    imagen_url,
                    estado
                    )
        VALUES('$cat_pro',
                '$nomp',
                '$precio',
                '$nombre_unico',
                '$estado'
                )";
$resultado = $conexion->query($sql);
header("Location: ../../ver_productos.php");
mysqli_close($conexion);
//cierre 
