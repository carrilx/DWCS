<?php 
    session_start();
    include "../header.html"; 
    $error = false;
    
    if(isset($_SESSION['caducidad']) && $_SESSION['caducidad'] <= time()){
        session_unset();
        session_regenerate_id(true);
    }
    if(isset($_SESSION['nic'])){
        header('Location: restringido.php');
        exit;
    }

    //Recuperar datos si llegan por post.
    if (isset($_POST['nic']) && isset($_POST['pass'])) {
        include("funciones.php");
        if (comprobar_usuario($_POST['nic'], $_POST['pass'])) {
            //Esto tienes que modificarlo
            session_regenerate_id(true);
            $_SESSION['nic'] = $_POST['nic'];
            $_SESSION['caducidad'] = time()+ 300;
            header('Location: restringido.php');
            echo "Login correcto!";
        } else {
            $error = true;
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
            <input type="text" name="nic" required><br>
            <label for="pass">Contraseña</label><br>
            <input type="password" name="pass" required><br>
            <button type="submit">Acceder</button>
        </form>
    </fieldset>
    <a href="registro.php">Registrar usuario</a>

    <?php
        if($error){
            echo '<h2 style="color:white;background-color:red;">Usuario y contraseña incorrectos.</h2>';
        }
    ?>
</body>

</html>