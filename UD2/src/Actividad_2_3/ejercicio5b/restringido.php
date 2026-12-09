<?php
session_start();
if (!isset($_SESSION['nic'])) {
    header("Location: login.php");
    exit();
}
if ($_SESSION['renovacion'] <= time()) {
    session_regenerate_id(true);
    $_SESSION['renovacion'] = time() + 600;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    <script src="scripts/script.js" defer></script>
    <link rel="stylesheet" href="styles/styles.css">
    <title>Sección restringida</title>
</head>

<body>
    <header id="header">
        <img src="https://picsum.photos/seed/picsum/200/300" alt="imagen logo">
        <nav>
            <ul id="links">
                <li><a href="login.php">Log Out</a></li>
            </ul>
        </nav>
    </header>
    <h1>Tienda</h1>
    <main class="container">
        <section class="row" id="lista-productos"></section>
        <section id="carrito">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Producto</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Acción</th>
                        <th scope="col">Subtotal</th>
                    </tr>
                </thead>
                <tbody id="body-carrito"></tbody>
                <tfoot>
                    <tr id="footer-carrito">
                        <th scope="row" colspan="5">Carrito vacío - comienza a comprar.</th>
                    </tr>
                </tfoot>
            </table>
        </section>
    </main>


</body>

</html>