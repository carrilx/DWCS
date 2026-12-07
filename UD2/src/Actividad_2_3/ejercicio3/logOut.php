<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'GET'){
    if(isset($_GET['logout']) && $_GET['logout'] === 'true'){
        session_unset();
        session_destroy();
    }else{
        header('Location: login.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LogOut</title>
</head>
<body>
    <h1>Sesion cerrada</h1>
</body>
</html>