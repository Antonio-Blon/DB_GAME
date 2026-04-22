<?php
require 'conexion.php';
session_start();
$userCorreo = trim($_POST['correo']);
$userPass   = trim($_POST['upass']);
if (empty($userCorreo) || empty($userPass)) {
    header("Location: ../IniciarSesion.php?error=user");
    exit;
}
$sql = "SELECT * FROM usuarios WHERE correo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $userCorreo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($row['pass'] === $userPass) {
        $_SESSION['user_sesion'] = $row;
        header("Location: ../index.php?login=ok");
    } else {
        header("Location: ../inicarSesion.php?error=user");
    }
}
