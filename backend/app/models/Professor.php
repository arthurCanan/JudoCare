<?php

namespace App\models;

class Professor implements \JsonSerializable{
    private ?int $id_professor;
    private int $id_academia;
    private string $nome;
    private ?string $graduacao;
    private ?string $especializacao;

    public function __construct(
        int $id_academia,
        string $nome,
        ?string $graduacao = null,
        ?string $especializacao = null,
        ?int $id_professor = null
    ){
        $this->id_academia = $id_academia;
        $this->nome = $nome;
        $this->graduacao = $graduacao;
        $this->especializacao = $especializacao;
        $this->id_professor = $id_professor;
    }

    // getters
    public function getIdProfessor(){
        return $this->id_professor;
    }

    public function getIdAcademia(){
        return $this->id_academia;
    }

    public function getNome(){
        return $this->nome;
    }

    public function getGraduacao(){
        return $this->graduacao;
    }

    public function getEspecializacao(){
        return $this->especializacao;
    }

    // setters
    public function setNome(string $nome){
        $this->nome = $nome;
    }

    public function setGraduacao(?string $graduacao){
        $this->graduacao = $graduacao;
    }

    public function setEspecializacao(?string $especializacao){
        $this->especializacao = $especializacao;
    }

    // abstract implementation
    public function jsonSerialize(): mixed{
        return [
            'id_professor'   => $this->id_professor,
            'id_academia'   => $this->id_academia,
            'nome'           => $this->nome,
            'graduacao'      => $this->graduacao,
            'especializacao' => $this->especializacao,
        ];
    }
}