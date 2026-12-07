<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Iniciar sesión</title>
</head>

<body class="bg-light">
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-7 col-lg-5">
                <section class="card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h3 mb-4">Iniciar sesión</h1>

                        <?php if ($error !== null): ?>
                            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label" for="nic">Nombre de usuario</label>
                                <input class="form-control" id="nic" type="text" name="nic" value="<?= htmlspecialchars($nic, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="pass">Contraseña</label>
                                <input class="form-control" id="pass" type="password" name="pass" required>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" id="recuerdame" type="checkbox" name="recuerdame">
                                <label class="form-check-label" for="recuerdame">Recordarme</label>
                            </div>
                            <button class="btn btn-primary w-100" type="submit">Acceder</button>
                        </form>

                        <p class="mt-4 mb-0 text-center">
                            ¿No tienes cuenta? <a href="index.php?pagina=registro">Regístrate</a>
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>

</html>
