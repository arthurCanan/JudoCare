<?php

namespace App\Repositories;

use PDO;
use App\models\Acompanhamento;

class AcompanhamentoRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(Acompanhamento $acompanhamento){
        $sql = "INSERT INTO acompanhamento(
                    id_crianca,
                    id_psicologo,
                    descricao,
                    observacoes,
                    data_inicio
                ) VALUES (
                    :id_crianca,
                    :id_psicologo,
                    :descricao,
                    :observacoes,
                    :data_inicio
                );";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_crianca' => $acompanhamento->getIdCrianca(),
            ':id_psicologo' => $acompanhamento->getIdPsicologo(),
            ':descricao' => $acompanhamento->getDescricao(),
            ':observacoes' => $acompanhamento->getObservacoes(),
            ':data_inicio' => $acompanhamento->getDataInicio()
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findAllByPsicologo(int $id_psicologo){
        $sql = "SELECT  
                    a.*, 
                    c.nome as nome_crianca,
                    p.nome as nome_psico
                FROM acompanhamento a
                INNER JOIN crianca c
                    ON a.id_crianca = c.id_crianca
                INNER JOIN psicologo p
                    ON a.id_psicologo = p.id_psicologo
                WHERE a.id_psicologo = :id_psicologo";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_psicologo' => $id_psicologo
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByIdAcompanhamento(int $id_acompanhamento){
        $sql = "SELECT * FROM acompanhamento
                    WHERE id_acompanhamento = :id_acompanhamento LIMIT 1;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_acompanhamento' => $id_acompanhamento]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$data){
            return null;
        }

        return new Acompanhamento(
            $data['id_crianca'],
            $data['id_psicologo'],
            $data['descricao'],
            $data['data_inicio'],
            $data['observacoes'],
            $data['id_acompanhamento'],
            $data['data_fim'],
            $data['status']
        );
    }

    public function findAllByIdCriancaForFamilia(int $id_familia){
        $sql = 'SELECT 
                    a.id_acompanhamento,
                    a.observacoes,
                    a.descricao,
                    a.data_inicio,
                    a.data_fim,
                    a.status,
                    c.nome as nome_crianca,
                    p.nome as nome_psico
                FROM acompanhamento a
                JOIN crianca c
                    ON a.id_crianca = c.id_crianca
                JOIN psicologo p
                    ON a.id_psicologo = p.id_psicologo
                WHERE c.id_familia = :id_familia
                ORDER BY a.data_inicio DESC;';     
        $smt = $this->pdo->prepare($sql);
        $smt->execute([':id_familia' => $id_familia]);

        return $smt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllByIdCriancaForAcademia(int $id_academia){
        $sql = 'SELECT * 
                FROM acompanhamento a
                JOIN crianca c
                    ON a.id_crianca = c.id_crianca
                JOIN matricula m
                    ON m.id_crianca = c.id_crianca 
                WHERE m.id_academia = :id_academia
                    AND m.status_matricula = "ATIVA"
                ORDER BY a.data_inicio DESC;'; 
        $smt = $this->pdo->prepare($sql);
        $smt->execute([':id_academia'=> $id_academia]);
        
        return $smt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update(Acompanhamento $acompanhamento){
        $sql = "UPDATE acompanhamento SET
                    descricao = :descricao,
                    observacoes = :observacoes,
                    data_fim = :data_fim,
                    status = :status
                WHERE id_acompanhamento = :id_acompanhamento;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':descricao' => $acompanhamento->getDescricao(),
            ':observacoes' => $acompanhamento->getObservacoes(),
            ':data_fim' => $acompanhamento->getDataFim(),
            ':status' => $acompanhamento->getStatus(),
            ':id_acompanhamento' => $acompanhamento->getIdAcompanhamento()
        ]);

        return $stmt->rowCount() > 0;
    }

    public function findRecentesForPsicologo(int $id_psicologo){
        $sql = "SELECT 
                    *,
                    c.nome AS crianca
                FROM acompanhamento a
                JOIN crianca c
                    ON a.id_crianca = c.id_crianca
                WHERE id_psicologo = :id_psicologo
                ORDER BY data_inicio DESC
                LIMIT 5;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_psicologo' => $id_psicologo]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findRecentesForFamilia(int $id_familia){
        $sql = 'SELECT
                    c.nome as nome_crianca,
                    a.descricao,
                    a.status
                FROM acompanhamento a
                JOIN crianca c
                    ON a.id_crianca = c.id_crianca
                WHERE c.id_familia = :id_familia
                ORDER BY a.data_inicio DESC
                    LIMIT 5;';     
        $smt = $this->pdo->prepare($sql);
        $smt->execute([':id_familia' => $id_familia]);

        return $smt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findRecentesForAcademia(int $id_academia){
        $sql = 'SELECT *
                FROM acompanhamento a
                JOIN crianca c
                    ON a.id_crianca = c.id_crianca
                JOIN matricula m
                    ON m.id_crianca = c.id_crianca 
                WHERE m.id_academia = :id_academia
                    AND m.status_matricula = "ATIVA"
                ORDER BY a.data_inicio DESC
                    LIMIT 5;'; 
        $smt = $this->pdo->prepare($sql);
        $smt->execute([':id_academia'=> $id_academia]);
        
        return $smt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByIdCrianca(int $id_crianca)
{
    $sql = "SELECT
                a.observacoes,
                a.descricao,
                a.data_inicio,
                a.data_fim,
                a.status,
                c.nome as nome_crianca,
                p.nome as nome_psico
            FROM acompanhamento a
            INNER JOIN crianca c
                on a.id_crianca = c.id_crianca
            INNER JOIN psicologo p
                on p.id_psicologo = a.id_psicologo
            WHERE id_crianca = :id_crianca";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        ':id_crianca' => $id_crianca
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function countAcompanhamentosByPsicologo(int $id_psicologo){
        $sql = "SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN status = 'EM_ANDAMENTO' THEN 1 ELSE 0 END) AS em_andamento,
                    SUM(CASE WHEN status = 'CONCLUIDO' THEN 1 ELSE 0 END) AS concluidos
                FROM acompanhamento
                    WHERE id_psicologo = :id_psicologo;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_psicologo' => $id_psicologo]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [
            'total' => 0,
            'em_andamento' => 0,
            'concluidos' => 0
        ];
    }
}