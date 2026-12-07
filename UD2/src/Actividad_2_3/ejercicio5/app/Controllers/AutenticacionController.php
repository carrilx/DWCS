<?php

require_once __DIR__ . '/../Config/Database.php';
require_once __DIR__ . '/../Models/UsuarioDAO.php';
require_once __DIR__ . '/../Sesion.php';

final class AutenticacionController
{
    private function usuarios(): UsuarioDAO
    {
        return new UsuarioDAO(Database::connect());
    }

    public function login(): void
    {
        Sesion::iniciar();

        if (Sesion::autenticada()) {
            header('Location: index.php?pagina=tienda');
            exit;
        }

        $nic = $_COOKIE['recuerdame'] ?? '';
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nic = trim((string) ($_POST['nic'] ?? ''));
            $password = (string) ($_POST['pass'] ?? '');

            try {
                if ($this->usuarios()->autenticar($nic, $password)) {
                    session_regenerate_id(true);
                    $_SESSION['nic'] = $nic;
                    $_SESSION['renovacion'] = time() + 600;

                    if (isset($_POST['recuerdame'])) {
                        setcookie('recuerdame', $nic, time() + 2592000);
                    }

                    header('Location: index.php?pagina=tienda');
                    exit;
                }

                $error = 'El nombre de usuario o la contraseña no son correctos.';
            } catch (PDOException $exception) {
                error_log('Error al iniciar sesión: ' . $exception->getMessage());
                $error = 'No se pudo comprobar el acceso. Inténtalo de nuevo más tarde.';
            }
        }

        require __DIR__ . '/../Views/login.php';
    }

    public function registro(): void
    {
        $datos = [
            'nombre' => '',
            'ape1' => '',
            'ape2' => '',
            'mail' => '',
            'nic' => '',
        ];
        $error = null;
        $registrado = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach ($datos as $campo => $valor) {
                $datos[$campo] = trim((string) ($_POST[$campo] ?? ''));
            }

            $password = (string) ($_POST['pass'] ?? '');
            $password2 = (string) ($_POST['pass2'] ?? '');

            if ($datos['nombre'] === '' || $datos['ape1'] === '' || $datos['mail'] === '' || $datos['nic'] === '' || $password === '' || $password2 === '') {
                $error = 'Completa todos los campos obligatorios.';
            } elseif ($password !== $password2) {
                $error = 'Las contraseñas introducidas no coinciden.';
            } elseif (filter_var($datos['mail'], FILTER_VALIDATE_EMAIL) === false) {
                $error = 'El formato del correo electrónico no es correcto.';
            } else {
                try {
                    $usuarios = $this->usuarios();

                    if ($usuarios->existe($datos['nic'], $datos['mail'])) {
                        $error = 'El nombre de usuario y/o el correo ya existen.';
                    } else {
                        $usuarios->registrar(
                            $datos['nombre'],
                            $datos['ape1'],
                            $datos['ape2'] === '' ? null : $datos['ape2'],
                            $datos['mail'],
                            $datos['nic'],
                            $password
                        );
                        $registrado = true;
                    }
                } catch (PDOException $exception) {
                    error_log('Error al registrar usuario: ' . $exception->getMessage());
                    $error = 'No se pudo completar el registro. Inténtalo de nuevo más tarde.';
                }
            }
        }

        require __DIR__ . '/../Views/registro.php';
    }
}
