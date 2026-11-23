<?php
session_start();
require_once "funciones.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nic = $_POST['nic'];
    $pass = $_POST['pass'];

    if (comprobar_usuario($nic, $pass) == true) {
        $_SESSION['nic'] = $nic;
        header("Location: restringido.php");
        exit;
    }else{
        var_dump("Fallo de login");
    }
}
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <fieldset>
        <form action="" method="post">
            <label for="nic">Nombre de usuario (nic)</label><br>
            <input type="text" name="nic"><br>
            <label for="pass">Contraseña</label><br>
            <input type="password" name="pass"><br>
            <button type="submit">Acceder</button>
        </form>
    </fieldset>
    <a href="registro.php">Registrar usuario</a>
    <a href="restringido.php">Restringido</a>

</body>

</html>