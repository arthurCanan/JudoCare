<?php

namespace App\models;

class Academia implements \JsonSerializable
{
    private ?int $id_academia;
    private int $id_usuario;
    private string $nome_fantasia;
    private ?string $endereco;
    private ?string $cidade;
    private ?string $telefone;

    public function __construct(
        int $id_usuario,
        string $nome_fantasia,
        ?int $id_academia = null,
        ?string $endereco = null,
        ?string $cidade = null,
        ?string $telefone = null
    ) {
        $this->id_academia = $id_academia;
        $this->id_usuario = $id_usuario;
        $this->nome_fantasia = $nome_fantasia;
        $this->endereco = $endereco;
        $this->cidade = $cidade;
        $this->telefone = $telefone;
    }

    // getters
    public function getIdUsuario()
    {
        return $this->id_usuario;
    }

    public function getIdAcademia()
    {
        return $this->id_academia;
    }

    public function getNomeFantasia()
    {
        return $this->nome_fantasia;
    }

    public function getEndereco()
    {
        return $this->endereco;
    }

    public function getCidade()
    {
        return $this->cidade;
    }

    public function getTelefone()
    {
        return $this->telefone;
    }

    // setters
    public function setIdAcademia(int $id_academia): void
    {
        $this->id_academia = $id_academia;
    }

    public function setIdUsuario(int $id_usuario): void
    {
        $this->id_usuario = $id_usuario;
    }

    public function setNomeFantasia(string $nome_fantasia): void
    {
        $this->nome_fantasia = $nome_fantasia;
    }

    public function setEndereco(?string $endereco): void
    {
        $this->endereco = $endereco;
    }

    public function setCidade(?string $cidade): void
    {
        $this->cidade = $cidade;
    }

    public function setTelefone(?string $telefone): void
    {
        $this->telefone = $telefone;
    }

    public function jsonSerialize(): array
    {
        return [
            'id_academia' => $this->id_academia,
            'id_usuario' => $this->id_usuario,
            'nome_fantasia' => $this->nome_fantasia,
            'endereco' => $this->endereco,
            'cidade' => $this->cidade,
            'telefone' => $this->telefone
        ];
    }
}
