<?php

namespace App\Repositories;

use PDO;

class AgendaRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // CRIAR SESSÃO
    public function create(
        int $id_acompanhamento,
        string $data_hora,
        ?string $observacao = null
    ){
        $sql = "INSERT INTO agenda (
                    id_acompanhamento,
                    data_hora,
                    status_agenda,
                    observacao
                )
                VALUES (
                    :id_acompanhamento,
                    :data_hora,
                    'AGENDADO',
                    :observacao
                )";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id_acompanhamento' => $id_acompanhamento,
            ':data_hora' => $data_hora,
            ':observacao' => $observacao
        ]);
    }

    // LISTAR TODA A AGENDA DO PSICÓLOGO
    public function findAllByPsicologo(int $id_psicologo)
    {
        $sql = "SELECT
                    ag.id_agenda,
                    ag.data_hora,
                    ag.status_agenda,
                    ag.observacao,

                    a.id_acompanhamento,

                    c.id_crianca,
                    c.nome AS nome_crianca

                FROM agenda ag

                INNER JOIN acompanhamento a
                    ON a.id_acompanhamento = ag.id_acompanhamento

                INNER JOIN crianca c
                    ON c.id_crianca = a.id_crianca

                WHERE a.id_psicologo = :id_psicologo

                ORDER BY ag.data_hora ASC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_psicologo' => $id_psicologo
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // BUSCAR SESSÃO ESPECÍFICA
    public function findById(int $id_agenda)
    {
        $sql = "SELECT
                    ag.id_agenda,
                    ag.id_acompanhamento,
                    ag.data_hora,
                    ag.status_agenda,
                    ag.observacao,

                    c.id_crianca,
                    c.nome AS nome_crianca

                FROM agenda ag

                INNER JOIN acompanhamento a
                    ON a.id_acompanhamento = ag.id_acompanhamento

                INNER JOIN crianca c
                    ON c.id_crianca = a.id_crianca

                WHERE ag.id_agenda = :id_agenda";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_agenda' => $id_agenda
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // LISTAR PRÓXIMAS SESSÕES
    public function findProximasByPsicologo(int $id_psicologo)
    {
        $sql = "SELECT
                    ag.id_agenda,
                    ag.data_hora,
                    ag.status_agenda,

                    c.nome AS nome_crianca

                FROM agenda ag

                INNER JOIN acompanhamento a
                    ON a.id_acompanhamento = ag.id_acompanhamento

                INNER JOIN crianca c
                    ON c.id_crianca = a.id_crianca

                WHERE a.id_psicologo = :id_psicologo
                AND ag.data_hora >= NOW()

                ORDER BY ag.data_hora ASC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_psicologo' => $id_psicologo
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ATUALIZAR STATUS
    public function updateStatus(
        int $id_agenda,
        string $status_agenda
    ){
        $sql = "UPDATE agenda
                SET status_agenda = :status_agenda
                WHERE id_agenda = :id_agenda";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':status_agenda' => $status_agenda,
            ':id_agenda' => $id_agenda
        ]);
    }

    // EDITAR DATA
    public function updateData(
        int $id_agenda,
        string $data_hora
    ){
        $sql = "UPDATE agenda
                SET data_hora = :data_hora
                WHERE id_agenda = :id_agenda";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':data_hora' => $data_hora,
            ':id_agenda' => $id_agenda
        ]);
    }

    // DELETAR
    public function delete(int $id_agenda)
    {
        $sql = "DELETE FROM agenda
                WHERE id_agenda = :id_agenda";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id_agenda' => $id_agenda
        ]);
    }

    // CONTAGEM DASHBOARD
    public function countByPsicologo(int $id_psicologo)
    {
        $sql = "SELECT COUNT(*) as total

                FROM agenda ag

                INNER JOIN acompanhamento a
                    ON a.id_acompanhamento = ag.id_acompanhamento

                WHERE a.id_psicologo = :id_psicologo";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_psicologo' => $id_psicologo
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}