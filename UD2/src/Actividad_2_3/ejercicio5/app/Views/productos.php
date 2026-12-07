<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script>
        const carrito = <?= json_encode(
                            Sesion::recuperarCarrito(),
                            JSON_HEX_TAG
                        ) ?>;
    </script>
    <script src="scripts/myscript.js?v=<?= filemtime(__DIR__ . '/../../scripts/myscript.js') ?>" defer></script>
    <title>Catálogo y carrito</title>
</head>

<body class="bg-light">
    <main class="container py-4">
        <header class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h2 mb-0">Catálogo de productos</h1>
            <span class="text-muted">Sesión: <?= htmlspecialchars((string) $_SESSION['nic'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
        </header>

        <section aria-label="Productos disponibles">
            <div class="row my-4" id="lista-productos"></div>
        </section>

        <section class="card shadow-sm p-3 p-md-4" aria-labelledby="carrito-titulo">
            <h2 class="h4" id="carrito-titulo">Carrito de la compra</h2>
            <div class="table-responsive">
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
            </div>
        </section>

        <template id="template-producto">
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                <div class="card h-100 shadow-sm">
                    <img src="" class="card-img-top" alt="">
                    <div class="card-body d-flex flex-column">
                        <h3 class="card-title h5"></h3>
                        <p class="card-text"></p>
                        <button class="btn btn-dark mt-auto" type="button">Añadir al carrito</button>
                    </div>
                </div>
            </div>
        </template>
        <template id="template-producto-carrito">
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <button class="btn btn-outline-primary btn-sm" type="button" aria-label="Aumentar cantidad">+</button>
                    <button class="btn btn-outline-danger btn-sm" type="button" aria-label="Reducir cantidad">-</button>
                </td>
                <td></td>
            </tr>
        </template>
    </main>
</body>

</html>