<?php
session_start();
if(!isset($_SESSION['nic'])){
    header("Location: login.php");
    exit();
}
if($_SESSION['renovacion']<=time()){
    session_regenerate_id(true);
    $_SESSION['renovacion'] = time() + 600;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sección restringida</title>
</head>
<body>
    <h1>Sección restringida</h1>
    Estás logueado con el usuario [nombre_usuario]. Pulsa aquí para salir: <a href="logOut.php?logout=true">Logout</a>
    <p>
        Esta sección esta restringida solo para los usuarios que están registrados.
    </p>
</body>
</html>