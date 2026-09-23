<?php

namespace App\Repositories;

use PDO;
use App\models\Relatorio;

class RelatorioRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(Relatorio $relatorio): int
    {
        $sql = "INSERT INTO relatorio (
                    id_acompanhamento,
                    titulo,
                    descricao,
                    conteudo,
                    observacoes,
                    atencao,
                    interacao_social,
                    controle_emocional,
                    comunicacao,
                    status_relatorio,
                    data_relatorio
                ) VALUES (
                    :id_acompanhamento,
                    :titulo,
                    :descricao,
                    :conteudo,
                    :observacoes,
                    :atencao,
                    :interacao_social,
                    :controle_emocional,
                    :comunicacao,
                    :status,
                    :data_relatorio
                )";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_acompanhamento' => $relatorio->getIdAcompanhamento(),
            ':titulo' => $relatorio->getTitulo(),
            ':descricao' => $relatorio->getDescricao(),
            ':conteudo' => $relatorio->getConteudo(),
            ':observacoes' => $relatorio->getObservacoes(),
            ':atencao' => $relatorio->getAtencao(),
            ':interacao_social' => $relatorio->getInteracaoSocial(),
            ':controle_emocional' => $relatorio->getControleEmocional(),
            ':comunicacao' => $relatorio->getComunicacao(),
            ':status' => $relatorio->getStatus(),
            ':data_relatorio' => $relatorio->getDataRelatorio()
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    private function baseSelect(): string
    {
        return "
            SELECT
                r.*,
                c.nome as nome_crianca,
                p.nome as nome_psicologo
            FROM relatorio r
            INNER JOIN acompanhamento a ON a.id_acompanhamento = r.id_acompanhamento
            INNER JOIN crianca c ON c.id_crianca = a.id_crianca
            INNER JOIN psicologo p ON p.id_psicologo = a.id_psicologo
        ";
    }

    public function findAllByPsicologo(int $id_psicologo): array
    {
        $sql = $this->baseSelect() . "
            WHERE a.id_psicologo = :id_psicologo
            ORDER BY r.data_relatorio DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_psicologo' => $id_psicologo]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllByFamilia(int $id_familia): array
    {
        $sql = "
            SELECT
                r.id_relatorio,
                r.id_acompanhamento,
                r.titulo,
                r.descricao,
                r.data_relatorio,
                r.atencao,
                r.interacao_social,
                r.controle_emocional,
                r.comunicacao,
                c.nome AS nome_crianca,
                p.nome AS nome_psicologo
            FROM relatorio r
            INNER JOIN acompanhamento a
                ON a.id_acompanhamento = r.id_acompanhamento
            INNER JOIN crianca c
                ON c.id_crianca = a.id_crianca
            INNER JOIN psicologo p
                ON p.id_psicologo = a.id_psicologo
            WHERE c.id_familia = :id_familia
            ORDER BY r.data_relatorio DESC
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_familia' => $id_familia
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByIdRelatorio(int $id_relatorio): ?array
    {
        $sql = $this->baseSelect() . "
            WHERE r.id_relatorio = :id_relatorio
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_relatorio' => $id_relatorio]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ?: null;
    }

    public function findAllByAcademia(int $id_academia): array
    {
        $sql = "
            SELECT DISTINCT
                r.id_relatorio,
                r.id_acompanhamento,
                r.titulo,
                r.descricao,
                r.data_relatorio,
                r.atencao,
                r.interacao_social,
                r.controle_emocional,
                r.comunicacao,
                c.nome AS nome_crianca,
                p.nome AS nome_psicologo
            FROM relatorio r
            INNER JOIN acompanhamento a
                ON a.id_acompanhamento = r.id_acompanhamento
            INNER JOIN crianca c
                ON c.id_crianca = a.id_crianca
            INNER JOIN psicologo p
                ON p.id_psicologo = a.id_psicologo
            INNER JOIN matricula m
                ON m.id_crianca = c.id_crianca
            WHERE m.id_academia = :id_academia
            AND m.status_matricula = 'ATIVA'
            ORDER BY r.data_relatorio DESC
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_academia' => $id_academia
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByAcompanhamentoForPsicologo(int $id_acompanhamento, int $id_psicologo): array
    {
        $sql = $this->baseSelect() . "
            WHERE r.id_acompanhamento = :id_acompanhamento
            AND a.id_psicologo = :id_psicologo
            ORDER BY r.data_relatorio DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_acompanhamento' => $id_acompanhamento,
            ':id_psicologo' => $id_psicologo
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByAcompanhamentoForFamilia(int $id_acompanhamento, int $id_familia): array
    {
        $sql = "
            SELECT
                r.id_relatorio,
                r.titulo,
                r.descricao,
                r.data_relatorio,
                r.atencao,
                r.interacao_social,
                r.controle_emocional,
                r.comunicacao,
                c.nome as nome_crianca,
                p.nome as nome_psicologo
            FROM relatorio r
            INNER JOIN acompanhamento a ON a.id_acompanhamento = r.id_acompanhamento
            INNER JOIN crianca c ON c.id_crianca = a.id_crianca
            INNER JOIN psicologo p ON p.id_psicologo = a.id_psicologo
            WHERE r.id_acompanhamento = :id_acompanhamento
            AND c.id_familia = :id_familia
            ORDER BY r.data_relatorio DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_acompanhamento' => $id_acompanhamento,
            ':id_familia' => $id_familia
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByAcompanhamentoForAcademia(int $id_acompanhamento, int $id_academia): array
    {
        $sql = "
            SELECT
                r.id_relatorio,
                r.titulo,
                r.data_relatorio,
                r.atencao,
                r.interacao_social,
                r.controle_emocional,
                r.comunicacao,
                c.nome as nome_crianca
            FROM relatorio r
            INNER JOIN acompanhamento a ON a.id_acompanhamento = r.id_acompanhamento
            INNER JOIN crianca c ON c.id_crianca = a.id_crianca
            INNER JOIN matricula m ON m.id_crianca = c.id_crianca
            WHERE r.id_acompanhamento = :id_acompanhamento
            AND m.id_academia = :id_academia
            AND m.status = 'ATIVA'
            ORDER BY r.data_relatorio DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_acompanhamento' => $id_acompanhamento,
            ':id_academia' => $id_academia
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update(Relatorio $relatorio): bool
    {
        $sql = "UPDATE relatorio SET
                    titulo = :titulo,
                    descricao = :descricao,
                    conteudo = :conteudo,
                    observacoes = :observacoes,
                    atencao = :atencao,
                    interacao_social = :interacao_social,
                    controle_emocional = :controle_emocional,
                    comunicacao = :comunicacao,
                    status = :status,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id_relatorio = :id_relatorio";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':titulo' => $relatorio->getTitulo(),
            ':descricao' => $relatorio->getDescricao(),
            ':conteudo' => $relatorio->getConteudo(),
            ':observacoes' => $relatorio->getObservacoes(),
            ':atencao' => $relatorio->getAtencao(),
            ':interacao_social' => $relatorio->getInteracaoSocial(),
            ':controle_emocional' => $relatorio->getControleEmocional(),
            ':comunicacao' => $relatorio->getComunicacao(),
            ':status' => $relatorio->getStatus(),
            ':id_relatorio' => $relatorio->getIdRelatorio()
        ]);
    }

    public function delete(int $id_relatorio): bool
    {
        $sql = "DELETE FROM relatorio WHERE id_relatorio = :id_relatorio";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_relatorio' => $id_relatorio]);

        return $stmt->rowCount() > 0;
    }
}