<?php

namespace App\models;

class Crianca implements \JsonSerializable
{
    private $id_crianca;
    private $id_familia;
    private $nome;
    private $data_nascimento;
    private $diagnostico;

    public function __construct(
        $id_familia,
        $nome,
        $data_nascimento,
        $diagnostico,
        $id_crianca = null
    ) {
        $this->id_crianca = $id_crianca;
        $this->id_familia = $id_familia;
        $this->nome = $nome;
        $this->data_nascimento = $data_nascimento;
        $this->diagnostico = $diagnostico;
    }

    // getters
    public function getIdCrianca()
    {
        return $this->id_crianca;
    }

    public function getIdFamilia()
    {
        return $this->id_familia;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getDataNascimento()
    {
        return $this->data_nascimento;
    }

    public function getDiagnostico()
    {
        return $this->diagnostico;
    }

    // setters
    public function setNome(string $nome){
        $this->nome = $nome;
    }

    public function setDataNascimento(string $data_nascimento): void
    {
        $this->data_nascimento = $data_nascimento;
    }

    public function setDiagnostico(?string $diagnostico){
        $this->diagnostico = $diagnostico;
    }

    public function jsonSerialize(): mixed{
        return [
            'id_crianca' => $this->id_crianca,
            'nome' => $this->nome,
            'data_nascimento' => $this->data_nascimento,
            'diagnostico' => $this->diagnostico,
        ];
    }
}
