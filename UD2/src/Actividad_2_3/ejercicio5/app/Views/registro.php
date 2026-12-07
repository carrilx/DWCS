<?php
/** @var array{nombre: string, ape1: string, ape2: string, mail: string, nic: string} $datos */
/** @var string|null $error */
/** @var bool $registrado */
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Registro de usuario</title>
</head>

<body class="bg-light">
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <section class="card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h3 mb-4">Crear una cuenta</h1>

                        <?php if ($error !== null): ?>
                            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
                        <?php elseif ($registrado): ?>
                            <div class="alert alert-success" role="status">Usuario registrado correctamente. <a href="index.php?pagina=login">Inicia sesión</a>.</div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label" for="nombre">Nombre</label>
                                <input class="form-control" id="nombre" type="text" name="nombre" value="<?= htmlspecialchars($datos['nombre'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="ape1">Primer apellido</label>
                                <input class="form-control" id="ape1" type="text" name="ape1" value="<?= htmlspecialchars($datos['ape1'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="ape2">Segundo apellido <span class="text-muted">(opcional)</span></label>
                                <input class="form-control" id="ape2" type="text" name="ape2" value="<?= htmlspecialchars($datos['ape2'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="mail">Correo electrónico</label>
                                <input class="form-control" id="mail" type="email" name="mail" value="<?= htmlspecialchars($datos['mail'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="nic">Nombre de usuario</label>
                                <input class="form-control" id="nic" type="text" name="nic" value="<?= htmlspecialchars($datos['nic'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="pass">Contraseña</label>
                                <input class="form-control" id="pass" type="password" name="pass" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="pass2">Repite la contraseña</label>
                                <input class="form-control" id="pass2" type="password" name="pass2" required>
                            </div>
                            <button class="btn btn-primary w-100" type="submit">Registrar</button>
                        </form>

                        <p class="mt-4 mb-0 text-center">
                            ¿Ya tienes cuenta? <a href="index.php?pagina=login">Inicia sesión</a>
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>

</html>
