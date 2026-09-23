<?php

namespace App\models;

use JsonSerializable;

class Relatorio implements JsonSerializable
{
    private ?int $id_relatorio;
    private int $id_acompanhamento;

    // 🟡 VISÃO DE CARD
    private string $titulo;
    private string $descricao;

    // 📄 PRONTUÁRIO COMPLETO
    private string $conteudo;
    private ?string $observacoes;

    // 📊 MÉTRICAS
    private ?string $atencao;
    private ?string $interacao_social;
    private ?string $controle_emocional;
    private ?string $comunicacao;

    // 🔐 CONTROLE
    private string $status;

    // 🕒 DATAS
    private string $data_relatorio;
    private string $created_at;
    private ?string $updated_at;

    public function __construct(
        int $id_acompanhamento,

        string $titulo,
        string $descricao,

        string $conteudo,
        ?string $observacoes = null,

        ?string $atencao = null,
        ?string $interacao_social = null,
        ?string $controle_emocional = null,
        ?string $comunicacao = null,

        string $status = 'rascunho',

        ?string $data_relatorio = null,
        ?int $id_relatorio = null,
        ?string $created_at = null,
        ?string $updated_at = null
    ) {
        $this->id_acompanhamento = $id_acompanhamento;

        // CARD
        $this->titulo = $titulo;
        $this->descricao = $descricao;

        // CONTEÚDO
        $this->conteudo = $conteudo;
        $this->observacoes = $observacoes;

        // MÉTRICAS
        $this->atencao = $atencao;
        $this->interacao_social = $interacao_social;
        $this->controle_emocional = $controle_emocional;
        $this->comunicacao = $comunicacao;

        // STATUS
        $this->status = $status;

        // DATAS
        $this->data_relatorio = $data_relatorio ?? date('Y-m-d H:i:s');
        $this->id_relatorio = $id_relatorio;
        $this->created_at = $created_at ?? date('Y-m-d H:i:s');
        $this->updated_at = $updated_at;
    }

    // GETTERS

    public function getIdRelatorio(): ?int {
        return $this->id_relatorio;
    }

    public function getIdAcompanhamento(): int {
        return $this->id_acompanhamento;
    }

    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getDescricao(): string {
        return $this->descricao;
    }

    public function getConteudo(): string {
        return $this->conteudo;
    }

    public function getObservacoes(): ?string {
        return $this->observacoes;
    }

    public function getAtencao(): ?string {
        return $this->atencao;
    }

    public function getInteracaoSocial(): ?string {
        return $this->interacao_social;
    }

    public function getControleEmocional(): ?string {
        return $this->controle_emocional;
    }

    public function getComunicacao(): ?string {
        return $this->comunicacao;
    }

    public function getStatus(): string {
        return $this->status;
    }

    public function getDataRelatorio(): string {
        return $this->data_relatorio;
    }

    public function getCreatedAt(): string {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?string {
        return $this->updated_at;
    }

    // SETTERS (principais)

    public function setTitulo(string $titulo): void {
        $this->titulo = $titulo;
    }

    public function setDescricao(string $descricao): void {
        $this->descricao = $descricao;
    }

    public function setConteudo(string $conteudo): void {
        $this->conteudo = $conteudo;
    }

    public function setObservacoes(?string $observacoes): void {
        $this->observacoes = $observacoes;
    }

    public function setStatus(string $status): void {
        $this->status = $status;
    }

    public function setUpdatedAt(?string $updated_at): void {
        $this->updated_at = $updated_at;
    }

    // JSON

    public function jsonSerialize(): mixed {
        return [
            'id_relatorio' => $this->id_relatorio,
            'id_acompanhamento' => $this->id_acompanhamento,

            // CARD
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,

            // COMPLETO
            'conteudo' => $this->conteudo,
            'observacoes' => $this->observacoes,

            // MÉTRICAS
            'atencao' => $this->atencao,
            'interacao_social' => $this->interacao_social,
            'controle_emocional' => $this->controle_emocional,
            'comunicacao' => $this->comunicacao,

            // STATUS
            'status' => $this->status,

            // DATAS
            'data_relatorio' => $this->data_relatorio,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}