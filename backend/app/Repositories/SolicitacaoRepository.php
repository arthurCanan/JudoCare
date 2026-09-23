<?php

namespace App\Repositories;

use App\models\Solicitacao_matricula;
use PDO;

class SolicitacaoRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(Solicitacao_matricula $solicitacao) {
        $sql = 'INSERT INTO solicitacao_matricula(
                    id_crianca,
                    id_academia,
                    status_solicitacao,
                    observacao,
                    motivo_recusa,
                    data_solicitacao
                ) VALUES (
                    :id_crianca,
                    :id_academia,
                    :status_solicitacao,
                    :observacao,
                    :motivo_recusa,
                    :data_solicitacao
                );';

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_crianca' => $solicitacao->getIdCrianca(),
            ':id_academia' => $solicitacao->getIdAcademia(),
            ':status_solicitacao' => $solicitacao->getStatusSolicitacao(),
            ':observacao' => $solicitacao->getObservacao(),
            ':motivo_recusa' => $solicitacao->getMotivoRecusa(),
            ':data_solicitacao' => $solicitacao->getDataSolicitacao()
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findById(int $id_solicitacao) {
        $sql = 'SELECT *
                FROM solicitacao_matricula sm
                WHERE id_solicitacao = :id_solicitacao';

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_solicitacao' => $id_solicitacao
        ]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new Solicitacao_matricula(
            $data['id_crianca'],
            $data['id_academia'],
            $data['status_solicitacao'],
            $data['data_solicitacao'],
            $data['id_solicitacao'],
            $data['observacao'],
            $data['motivo_recusa'] ?? null
        );
    }

    public function findAllPendentesByAcademia($id_academia) {
        $sql = 'SELECT
                    sm.id_solicitacao,
                    sm.status_solicitacao,
                    sm.observacao,
                    sm.motivo_recusa,
                    sm.data_solicitacao,
                    c.nome AS nome_crianca,
                    a.nome_fantasia AS nome_academia
                FROM solicitacao_matricula sm
                INNER JOIN crianca c ON c.id_crianca = sm.id_crianca
                INNER JOIN academia a ON a.id_academia = sm.id_academia
                WHERE sm.id_academia = :id_academia
                AND sm.status_solicitacao = "PENDENTE"';

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_academia' => $id_academia
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function findAllByFamilia(int $id_familia) {
        $sql = 'SELECT
                    sm.id_solicitacao,
                    sm.status_solicitacao,
                    sm.observacao,
                    sm.motivo_recusa,
                    sm.data_solicitacao,
                    c.nome AS nome_crianca,
                    a.nome_fantasia AS nome_academia
                FROM solicitacao_matricula sm
                INNER JOIN crianca c ON c.id_crianca = sm.id_crianca
                INNER JOIN academia a ON a.id_academia = sm.id_academia
                WHERE c.id_familia = :id_familia
                ORDER BY sm.data_solicitacao DESC
                LIMIT 5';

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_familia' => $id_familia
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function updateStatus(int $id_solicitacao, string $newStatus, ?string $motivo = null) {
        $sql = 'UPDATE solicitacao_matricula
                SET status_solicitacao = :status_solicitacao,
                    motivo_recusa = :motivo_recusa
                WHERE id_solicitacao = :id_solicitacao';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':status_solicitacao' => $newStatus,
            ':motivo_recusa' => $motivo,
            ':id_solicitacao' => $id_solicitacao
        ]);

        if (!$success) {
            var_dump($stmt->errorInfo());
            exit;
        }

        return true;
    }
}
?>