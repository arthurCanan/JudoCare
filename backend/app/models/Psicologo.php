<?php

namespace App\models;

class Psicologo
{
    private ?int $id_psicologo;
    private int $id_usuario;
    private string $nome;
    private string $crp;
    private ?string $especialidade;
    private ?string $cidade;

    public function __construct(
        int $id_usuario,
        string $crp,
        string $nome,
        ?int $id_psicologo = null,
        ?string $especialidade = null,
        ?string $cidade = null
    ) {
        $this->id_psicologo = $id_psicologo;
        $this->id_usuario = $id_usuario;
        $this->crp = $crp;
        $this->nome = $nome;
        $this->especialidade = $especialidade;
        $this->cidade = $cidade;
    }

    // getters
    public function getIdPsicologo()
    {
        return $this->id_psicologo;
    }

    public function getIdUsuario()
    {
        return $this->id_usuario;
    }

    public function getCrp()
    {
        return $this->crp;
    }

    public function getNome(){
        return $this->nome;
    }

    public function getEspecialidade()
    {
        return $this->especialidade;
    }

    public function getCidade()
    {
        return $this->cidade;
    }
}
