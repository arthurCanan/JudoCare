<?php

namespace App\Repositories;

use PDO;
use App\models\Matricula;

class MatriculaRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(Matricula $matricula)
    {
        [$sql, $params] = $this->buildInsert($matricula);

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int) $this->pdo->lastInsertId();
    }

    public function buildInsert(Matricula $matricula){
        $campos = ['id_academia', 'id_crianca'];
        $placeholders = [':id_academia', ':id_crianca'];
        $params = [
            ':id_academia' => $matricula->getIdAcademia(),
            ':id_crianca' => $matricula->getIdCrianca() 
        ];

        if($matricula->getDataMatricula() != null){
            $campos[] = 'data_matricula';
            $placeholders[] = ':data_matricula';
            $params[':data_matricula'] = $matricula->getDataMatricula();
        }

        if($matricula->getStatus() != null){
            $campos[] = 'status_matricula';
            $placeholders[] = ':status_matricula';
            $params[':status_matricula'] = $matricula->getStatus();
        }

        $sql = \sprintf(
            "INSERT INTO matricula(%s) VALUES (%s);",
            implode(', ', $campos),
            implode(', ', $placeholders)
        );

        return [$sql, $params];
    }

    public function findByIdMatricula(int $id_martricula)
    {
        $sql = "SELECT * FROM matricula
                    WHERE id_matricula = :id_matricula LIMIT 1;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_matricula' => $id_martricula]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new Matricula(
            $data['id_academia'],
            $data['id_crianca'],
            $data['data_matricula'],
            $data['status_matricula'],
            $data['id_matricula']?? null,
        );
    }

    public function findAllByIdAcademia(int $id_academia)
    {
        $sql = "SELECT *,
                    c.nome AS crianca,
                    c.diagnostico,
                    f.nome_responsavel AS responsavel
                FROM matricula m
                    JOIN crianca c 
                        ON m.id_crianca = c.id_crianca
                    JOIN familia f 
                        ON c.id_familia = f.id_familia
                WHERE m.id_academia = :id_academia
                    ORDER BY data_matricula;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_academia' => $id_academia]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update(Matricula $matricula)
    {
        $sql = "UPDATE matricula SET
                    data_matricula = :data_matricula,
                    status_matricula = :status_matricula
                WHERE id_matricula = :id_matricula;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':data_matricula' => $matricula->getDataMatricula(),
            ':status_matricula' => $matricula->getStatus(),
            ':id_matricula' => $matricula->getIdMatricula()
        ]);
        
        return $stmt->rowCount() > 0;
    }

    public function findRecentesForAcademia(int $id_academia)
    {
        $sql = "SELECT *,
                    c.nome AS crianca,
                    c.diagnostico,
                    f.nome_responsavel AS responsavel
                FROM matricula m
                    JOIN crianca c 
                        ON m.id_crianca = c.id_crianca
                    JOIN familia f 
                        ON c.id_familia = f.id_familia
                WHERE m.id_academia = :id_academia
                    ORDER BY data_matricula DESC
                    LIMIT 5;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_academia' => $id_academia]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByIdCrianca(int $id_crianca)
{
    $sql = "SELECT 
                m.id_matricula,
                a.id_academia,
                a.nome AS academia
            FROM matricula m
            INNER JOIN academia a
                ON a.id_academia = m.id_academia
            WHERE m.id_crianca = :id_crianca";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        ':id_crianca' => $id_crianca
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function countMatriculas(int $id_academia){
        $sql = "SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN status_matricula = 'INATIVA' THEN 1 ELSE 0 END) AS inativa,
                    SUM(CASE WHEN status_matricula = 'ATIVA' THEN 1 ELSE 0 END) AS ativa
                FROM matricula
                    WHERE id_academia = :id_academia";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":id_academia"=> $id_academia]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [
            'total' => 0,
            'ativa'=> 0,
            'inativa'=> 0
        ];
    }
}