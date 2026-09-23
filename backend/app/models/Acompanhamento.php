<?php

namespace App\models;

use JsonSerializable;

class Acompanhamento implements JsonSerializable{
    private ?int $id_acompanhamento;
    private int $id_crianca;
    private int $id_psicologo;
    private string $descricao;
    private ?string $observacoes;
    private string $data_inicio;
    private ?string $data_fim;
    private ?string $status;

    public function __construct(
        int $id_crianca,
        int $id_psicologo,
        string $descricao,
        string $data_inicio,    
        ?string $observacoes = null,
        ?int $id_acompanhamento = null,
        ?string $data_fim = null,
        ?string $status = 'EM_ANDAMENTO'
        )
    {
        $this->id_crianca = $id_crianca;
        $this->id_psicologo = $id_psicologo;
        $this->descricao = $descricao;
        $this->observacoes = $observacoes;
        $this->data_inicio = $data_inicio;
        $this->id_acompanhamento = $id_acompanhamento;
        $this->data_fim = $data_fim;
        $this->status = $status;
    }

    // getters
    public function getIdAcompanhamento(){
        return $this->id_acompanhamento;
    }

    public function getIdCrianca(){
        return $this->id_crianca;
    }

    public function getIdPsicologo(){
        return $this->id_psicologo;
    }

    public function getDescricao(){
        return $this->descricao;
    }

    public function getObservacoes(){
        return $this->observacoes;
    }

    public function getDataInicio(){
        return $this->data_inicio;
    }

    public function getDataFim(){
        return $this->data_fim;
    }

    public function getStatus(){
        return $this->status;
    }

    // setters
    public function setDescricao(string $descricao){
        $this->descricao = $descricao;
    }

    public function setObservacoes(?string $observacoes){
        $this->observacoes = $observacoes;
    }

    public function setDataInicio(string $data_inicio){
        $this->data_inicio = $data_inicio;
    }

    public function setStatus(string $status){
        $this->status = $status;
    }

    public function setDataFim(string $data_fim){
        $this->data_fim = $data_fim;
    }

    // abstract implementation
    public function jsonSerialize(): mixed{
        return [
            'id_acompanhamento' => $this->id_acompanhamento,
            'id_crianca' => $this->id_crianca,
            'id_psicologo' => $this->id_psicologo,
            'descricao' => $this->descricao,
            'observacoes' => $this->observacoes,
            'data_inicio' => $this->data_inicio
        ];
    }

}