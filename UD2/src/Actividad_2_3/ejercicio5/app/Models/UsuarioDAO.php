<?php

final class UsuarioDAO
{
    public function __construct(private PDO $conexion) {}

    public function existe(string $nic, string $mail): bool
    {
        $consulta = $this->conexion->prepare(
            'SELECT 1 FROM USUARIO WHERE nic = :nic OR mail = :mail LIMIT 1'
        );
        $consulta->execute([
            'nic' => $nic,
            'mail' => $mail,
        ]);

        return $consulta->fetchColumn() !== false;
    }

    public function registrar(
        string $nombre,
        string $apellido1,
        ?string $apellido2,
        string $mail,
        string $nic,
        string $password
    ): void {
        $consulta = $this->conexion->prepare(
            'INSERT INTO USUARIO (nombre, apellido1, apellido2, mail, pass, nic)
             VALUES (:nombre, :apellido1, :apellido2, :mail, :pass, :nic)'
        );
        $consulta->execute([
            'nombre' => $nombre,
            'apellido1' => $apellido1,
            'apellido2' => $apellido2,
            'mail' => $mail,
            'pass' => sha1($password),
            'nic' => $nic,
        ]);
    }

    public function autenticar(string $nic, string $password): bool
    {
        $consulta = $this->conexion->prepare(
            'SELECT pass FROM USUARIO WHERE nic = :nic'
        );
        $consulta->execute(['nic' => $nic]);
        $passwordGuardada = $consulta->fetchColumn();

        return is_string($passwordGuardada)
            && hash_equals($passwordGuardada, sha1($password));
    }
}
