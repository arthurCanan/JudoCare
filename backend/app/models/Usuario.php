<?php

namespace App\models;

class Usuario
{
    private $id_usuario;
    private $tipo_usuario;
    private $nome;
    private $email;
    private $senha;

    public function __construct(
        $tipo_usuario,
        $nome,
        $email,
        $senha,
        $id_usuario = null
    ) {
        $this->id_usuario = $id_usuario;
        $this->tipo_usuario = $tipo_usuario;
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = $senha;
    }

    public function getIdUsuario()
    {
        return $this->id_usuario;
    }

    public function getTipoUsuario()
    {
        return $this->tipo_usuario;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getSenha()
    {
        return $this->senha;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setSenha($senha)
    {
        $this->senha = $senha;
    }
}
