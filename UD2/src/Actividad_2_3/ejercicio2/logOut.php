<?php
if ($_SERVER['REQUEST_METHOD'] == 'GET'){
    $_GET['logout'];
    if($_GET['logout'] == true){
        session_unset();
    }else{
        var_dump("sasduifgassdauffbasd");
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