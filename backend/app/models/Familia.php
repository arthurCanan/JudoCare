<?php

namespace App\models;

class Familia
{
    private $id_familia;
    private $id_usuario;
    private $nome_responsavel;
    private $telefone;
    private $cidade;
    private $necessidades_especiais;


    public function __construct(
        $id_usuario,
        $nome_responsavel,
        $telefone = null,
        $cidade = null,
        $necessidades_especiais = null,
        $id_familia = null
    ) {
        $this->id_familia = $id_familia;
        $this->id_usuario = $id_usuario;
        $this->nome_responsavel = $nome_responsavel;
        $this->telefone = $telefone;
        $this->cidade = $cidade;
        $this->necessidades_especiais = $necessidades_especiais;
    }

    // getters
    public function getIdFamilia()
    {
        return $this->id_familia;
    }

    public function getIdUsuario()
    {
        return $this->id_usuario;
    }

    public function getNomeResponsavel()
    {
        return $this->nome_responsavel;
    }

    public function getTelefone()
    {
        return $this->telefone;
    }

    public function getCidade()
    {
        return $this->cidade;
    }

    public function getNecessidadesEspeciais()
    {
        return $this->necessidades_especiais;
    }
}
