<?php
session_start();
require_once "funciones.php";

if (isset($_SESSION['nic'])) {
    header("Location: restringido.php");
    exit;
}

if(isset($_COOKIE['recuerdame'])){
    $nic = $_COOKIE['recuerdame'];
}

if (isset($_POST['nic'], $_POST['pass'])) {
    $nic = $_POST['nic'];
    $pass = $_POST['pass'];

    if (comprobar_usuario($nic, $pass)) {
        session_regenerate_id(true);
        $_SESSION['nic'] = $nic;
        $_SESSION['renovacion'] = time() + 600;
        if(isset($_POST['recuerdame'])){
            setcookie('recuerdame', $nic, time() + 2592000);
        }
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
            <input type="text" name="nic" value="<?= isset($nic)?$nic: "" ?>"><br>
            <label for="pass">Contraseña</label><br>
            <input type="password" name="pass"><br>
            <button type="submit">Acceder</button><br>
            <input type="checkbox" name="recuerdame">
            <label for="recuerdame">Recuerdame</label>
        </form>
    </fieldset>
    <a href="registro.php">Registrar usuario</a>
    <a href="restringido.php">Restringido</a>

</body>

</html>