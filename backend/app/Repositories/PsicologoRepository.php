<?php

namespace App\Repositories;

use PDO;
use App\models\Psicologo;

class PsicologoRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(Psicologo $psicologo)
    {
        $sql = "INSERT INTO psicologo(
                    id_usuario,
                    crp,
                    nome,
                    especialidade,
                    cidade
                ) VALUES (
                    :id_usuario,
                    :crp,
                    :nome,
                    :especialidade,
                    :cidade
                );";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_usuario' => $psicologo->getIdUsuario(),
            ':crp' => $psicologo->getCrp(),
            ':nome' => $psicologo->getNome(),
            ':especialidade' => $psicologo->getEspecialidade(),
            ':cidade' => $psicologo->getCidade()
        ]);

        return $this->pdo->lastInsertId();
    }

    public function findByIdUsuario(int $id_usuario)
    {
        $sql = "SELECT * FROM psicologo
                    where id_usuario = :id_usuario LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_usuario' => $id_usuario
        ]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data) {
            return;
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
}
