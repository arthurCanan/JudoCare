<?php

namespace App\Repositories;

use App\core\Database;
use App\models\Familia;
use App\models\Psicologo;
use App\models\Academia;
use App\models\Usuario;
use PDO;

class UsuarioRepository
{
    private $connection;

    public function __construct()
    {
        $this->connection = Database::getInstance()->getConnection();
    }

    public function create(Usuario $usuario)
    {
        $sql = "INSERT INTO usuario (tipo_usuario, nome, email, senha) 
            VALUES (:tipo, :nome, :email, :senha)";
        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            ':tipo' => $usuario->getTipoUsuario(),
            ':nome' => $usuario->getNome(),
            ':email' => $usuario->getEmail(),
            ':senha' => password_hash($usuario->getSenha(), PASSWORD_DEFAULT)
        ]);
    }

    public function findByEmail(string $email)
    {
        $sql = "SELECT * FROM usuario WHERE email = :email LIMIT 1";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new Usuario(
            $data['tipo_usuario'],
            $data['nome'],
            $data['email'],
            $data['senha'],
            $data['id_usuario']
        );
    }

    public function findById(int $id)
    {
        $sql = "SELECT * FROM usuario WHERE id_usuario = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new Usuario(
            $data['tipo_usuario'],
            $data['nome'],
            $data['email'],
            $data['senha'],
            $data['id_usuario']
        );
    }

    public function findAll()
    {
        $sql = "SELECT * FROM usuario";
        $stmt = $this->connection->prepare($sql);

        $usuarios = [];

        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $usuarios[] = new Usuario(
                $data['tipo_usuario'],
                $data['nome'],
                $data['email'],
                $data['senha'],
                $data['id_usuario']
            );
        }

        return $usuarios;
    }

    public function findAcademiaByUsuarioId(int $id_usuario)
    {
        $sql = "SELECT * 
                FROM academia 
                WHERE id_usuario = :id_usuario";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':id_usuario' => $id_usuario]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new Academia(
            $id_usuario,
            $data['nome_fantasia'],
            $data['id_academia'],
            $data['endereco'],
            $data['cidade'],
            $data['telefone']
        );
    }

    public function findPsicologoByUsuarioId(int $id_usuario)
    {
        $sql = "SELECT * 
                FROM psicologo
                WHERE id_usuario = :id_usuario";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':id_usuario' => $id_usuario]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new Psicologo(
            $id_usuario,
            $data['crp'],
            $data['nome'],
            $data['id_psicologo'],
            $data['especialidade'],
            $data['cidade'],
        );
    }

    public function findFamiliaByUsuarioId(int $id_usuario)
    {
        $sql = "SELECT * 
                FROM familia
                WHERE id_usuario = :id_usuario";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':id_usuario' => $id_usuario]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new Familia(
            $id_usuario,
            $data['nome_responsavel'],
            $data['telefone'],
            $data['cidade'],
            $data['necessidades_especiais'],
            $data['id_familia']
        );
    }
}
