<?php

namespace App\models;

class Solicitacao_matricula {
    private ?int $id_solicitacao;
    private int $id_crianca;
    private int $id_academia;
    private ?string $statusSolicitacao;
    private ?string $observacao;
    private ?string $motivo_recusa; // ✅ NOVO CAMPO
    private ?string $data_solicitacao;

    public function __construct(
        int $id_crianca,
        int $id_academia,
        ?string $status_solicitacao = null,
        ?string $data_solicitacao = null,
        ?int $id_solicitacao = null,
        ?string $observacao = null,
        ?string $motivo_recusa = null // ✅ NOVO
    ){
        $this->id_crianca = $id_crianca;
        $this->id_academia = $id_academia;
        $this->statusSolicitacao = $status_solicitacao;
        $this->data_solicitacao = $data_solicitacao;
        $this->id_solicitacao = $id_solicitacao;
        $this->observacao = $observacao;
        $this->motivo_recusa = $motivo_recusa;
    }

    /* GETTERS */

    public function getIdSolicitacao(): ?int
    {
        return $this->id_solicitacao;
    }

    public function getIdCrianca(): int
    {
        return $this->id_crianca;
    }

    public function getIdAcademia(): int
    {
        return $this->id_academia;
    }

    public function getStatusSolicitacao(): ?string
    {
        return $this->statusSolicitacao;
    }

    public function getObservacao(): ?string
    {
        return $this->observacao;
    }

    public function getMotivoRecusa(): ?string // ✅ NOVO
    {
        return $this->motivo_recusa;
    }

    public function getDataSolicitacao(): ?string
    {
        return $this->data_solicitacao;
    }

    /* SETTERS */

    public function setIdSolicitacao(int $id_solicitacao): void
    {
        $this->id_solicitacao = $id_solicitacao;
    }

    public function setIdCrianca(int $id_crianca): void
    {
        $this->id_crianca = $id_crianca;
    }

    public function setIdAcademia(int $id_academia): void
    {
        $this->id_academia = $id_academia;
    }

    public function setStatusSolicitacao(string $status): void
    {
        $this->statusSolicitacao = $status;
    }

    public function setObservacao(?string $observacao): void
    {
        $this->observacao = $observacao;
    }

    public function setMotivoRecusa(?string $motivo_recusa): void // ✅ NOVO
    {
        $this->motivo_recusa = $motivo_recusa;
    }

    public function setDataSolicitacao(string $data_solicitacao): void
    {
        $this->data_solicitacao = $data_solicitacao;
    }
}
?>