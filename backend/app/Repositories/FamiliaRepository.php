<?php

namespace App\Repositories;

use PDO;
use App\models\Familia;

class FamiliaRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(Familia $familia)
    {
        $sql = "INSERT INTO familia(
                id_usuario,
                nome_responsavel,
                telefone,
                cidade,
                necessidades_especiais
            ) VALUES (
                :id_usuario,
                :nome_responsavel,
                :telefone,
                :cidade,
                :necessidades_especiais
            )";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_usuario' => $familia->getIdUsuario(),
            ':nome_responsavel' => $familia->getNomeResponsavel(),
            ':telefone' => $familia->getTelefone(),
            ':cidade' => $familia->getCidade(),
            ':necessidades_especiais' => $familia->getNecessidadesEspeciais()
        ]);

        return $this->pdo->lastInsertId();
    }

    public function findByUsuario($id_usuario)
    {
        $sql = "SELECT * FROM familia 
            WHERE id_usuario = :id_usuario LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_usuario' => $id_usuario]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new familia(
            $data['id_usuario'],
            $data['nome_responsavel'],
            $data['telefone'],
            $data['cidade'],
            $data['necessidades_especiais'],
            $data['id_familia']
        );
    }

    public function findByIdCrianca(int $id_crianca)
    {
        $sql = "
            SELECT 
                f.id_familia,
                f.id_usuario,
                f.nome_responsavel,
                f.telefone,
                f.cidade,
                f.necessidades_especiais

            FROM familia f

            INNER JOIN crianca c
                ON c.id_familia = f.id_familia

            WHERE c.id_crianca = :id_crianca

            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_crianca' => $id_crianca
        ]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$data){
            return null;
        }

        return new Familia(
            $data['id_usuario'],
            $data['nome_responsavel'],
            $data['telefone'],
            $data['cidade'],
            $data['necessidades_especiais'],
            $data['id_familia']
        );
    }
}
