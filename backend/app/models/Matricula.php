<?php

namespace App\models;

class Matricula implements \JsonSerializable{
    private ?int $id_matricula;
    private int $id_academia;
    private int $id_crianca;
    private ?string $data_matricula;
    private ?string $status;

    public function __construct(
        int $id_academia,
        int $id_crianca,
        ?string $data_matricula = null,
        ?string $status = "ATIVA",
        ?int $id_matricula = null
    )
    {
        $this->id_matricula = $id_matricula;
        $this->id_academia = $id_academia;
        $this->id_crianca = $id_crianca;
        $this->data_matricula = $data_matricula;
        $this->status = $status;    
    }

    // getters
    public function getIdMatricula(){
        return $this->id_matricula;
    }

    public function getIdAcademia(){
        return $this->id_academia;
    }

    public function getIdCrianca(){
        return $this->id_crianca;
    }

    public function getDataMatricula(){
        return $this->data_matricula;
    }

    public function getStatus(){
        return $this->status;
    }

    // setters
    public function setStatus(string $status){
        $this->status = $status;
    }

    public function jsonSerialize(): mixed
    {
        return [
            'id_matricula' => $this->id_matricula,
            'id_academia' => $this->id_academia,
            'id_crianca' => $this->id_crianca,
            'data_matricula' => $this->data_matricula,
            'status' => $this->status
        ];
    }
}