<?php

namespace App\Repositories;

use PDO;
use App\models\Crianca;
use Exception;
use PDOException;

class CriancaRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(Crianca $crianca)
    {
        $sql = "INSERT INTO crianca(
                id_familia, nome, data_nascimento, diagnostico
            ) VALUES(
                :id_familia,
                :nome,
                :data_nascimento,
                :diagnostico
            );";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_familia' => $crianca->getIdFamilia(),
            ':nome' => $crianca->getNome(),
            ':data_nascimento' => $crianca->getDataNascimento(),
            ':diagnostico' => $crianca->getDiagnostico()
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(Crianca $crianca)
    {
        $sql = "UPDATE crianca SET
                    nome = :nome,
                    data_nascimento = :data_nascimento,
                    diagnostico = :diagnostico
                WHERE id_crianca = :id_crianca
                    AND id_familia = :id_familia";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $crianca->getNome(),
            ':data_nascimento' => $crianca->getDataNascimento(),
            ':diagnostico' => $crianca->getDiagnostico(),
            ':id_crianca' => $crianca->getIdCrianca(),
            ':id_familia' => $crianca->getIdFamilia()
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id_crianca, int $id_familia)
    {
        $sql = "DELETE FROM crianca
                    WHERE id_crianca = :id_crianca
                    AND id_familia = :id_familia";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id_crianca' => $id_crianca,
            'id_familia' => $id_familia
        ]);

        return $stmt->rowCount() > 0;
    }
 
    public function findAllByFamilia(int $id_familia)
    {
        $sql = "SELECT
                    c.id_crianca,
                    c.nome,
                    c.data_nascimento,
                    c.diagnostico,

                    -- matrícula atual
                    (
                        SELECT m.status_matricula
                        FROM matricula m
                        WHERE m.id_crianca = c.id_crianca
                        ORDER BY m.id_matricula DESC
                        LIMIT 1
                    ) AS matricula,

                    (
                        SELECT a.nome_fantasia
                        FROM matricula m
                        JOIN academia a ON a.id_academia = m.id_academia
                        WHERE m.id_crianca = c.id_crianca
                        ORDER BY m.id_matricula DESC
                        LIMIT 1
                    ) AS academia,

                    -- último acompanhamento
                    (
                        SELECT acm.status
                        FROM acompanhamento acm
                        WHERE acm.id_crianca = c.id_crianca
                        ORDER BY acm.data_inicio DESC
                        LIMIT 1
                    ) AS acompanhamento,
                    
                    (
                        SELECT acm.data_inicio
                        FROM acompanhamento acm
                        WHERE acm.id_crianca = c.id_crianca
                        ORDER BY acm.data_inicio DESC
                        LIMIT 1
                    ) AS acompanhamento_data

                FROM crianca c
                WHERE c.id_familia = :id_familia;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_familia' => $id_familia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

   public function findAllForPsicologo()
{
    $sql = "SELECT
                c.id_crianca,
                c.nome,
                c.data_nascimento,
                c.diagnostico,
                f.nome_responsavel,

                -- matrícula atual
                (
                    SELECT m.status_matricula
                    FROM matricula m
                    WHERE m.id_crianca = c.id_crianca
                    ORDER BY m.id_matricula DESC
                    LIMIT 1
                ) AS matricula,

                -- academia atual
                (
                    SELECT a.nome_fantasia
                    FROM matricula m
                    INNER JOIN academia a
                        ON a.id_academia = m.id_academia
                    WHERE m.id_crianca = c.id_crianca
                    ORDER BY m.id_matricula DESC
                    LIMIT 1
                ) AS academia

            FROM crianca c
            INNER JOIN familia f
                ON f.id_familia = c.id_familia

            ORDER BY c.nome ASC";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function findByIdAndFamilia(int $id_familia, int $id_crianca)
    {
        $sql = "SELECT *
                FROM crianca
                WHERE id_familia = :id_familia
                    AND id_crianca = :id_crianca
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_familia' => $id_familia,
            ':id_crianca' => $id_crianca
        ]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new Crianca(
            $data['id_familia'],
            $data['nome'],
            $data['data_nascimento'],
            $data['diagnostico'],
            $data['id_crianca']
        );
    }

    public function findByIdCrianca(int $id_crianca)
    {
        $sql = "SELECT * FROM crianca
                    WHERE id_crianca = :id_crianca";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_crianca' => $id_crianca]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new Crianca(
            $data['id_familia'],
            $data['nome'],
            $data['data_nascimento'],
            $data['diagnostico'],
            $data['id_crianca']
        );
    }

    //terminar esse método depois
    public function findByIdCriancaForAcademia(int $id_crianca){
        $sql = "SELECT 
                    c.id_crianca, 
                    c.nome, 
                    c.data_nascimento, 
                    c.diagnostico, 
                    f.nome_responsavel,
                    f.id_familia
                FROM crianca c
                JOIN familia f 
                    ON f.id_familia = c.id_familia
                WHERE c.id_crianca = :id_crianca;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_crianca' => $id_crianca]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByIdCriancaForPsicologo(int $id_crianca){
        $sql = "SELECT 
                    c.id_crianca, 
                    c.nome, 
                    c.data_nascimento, 
                    c.diagnostico, 
                    f.nome_responsavel,
                    f.id_familia
                FROM crianca c
                JOIN familia f 
                    ON f.id_familia = c.id_familia
                WHERE c.id_crianca = :id_crianca;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_crianca' => $id_crianca]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    } 
}
