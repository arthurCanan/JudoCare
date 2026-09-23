<?php

namespace App\models;

class Agenda
{
    private $id_agenda;
    private $id_acompanhamento;
    private $data_hora;
    private $status;
    private $observacao;

    public function __construct(
        $id_acompanhamento,
        $data_hora,
        $status = 'AGENDADO',
        $observacao = null,
        $id_agenda = null
    ){
        $this->id_agenda = $id_agenda;
        $this->id_acompanhamento = $id_acompanhamento;
        $this->data_hora = $data_hora;
        $this->status = $status;
        $this->observacao = $observacao;
    }

    // GETTERS

    public function getIdAgenda()
    {
        return $this->id_agenda;
    }

    public function getIdAcompanhamento()
    {
        return $this->id_acompanhamento;
    }

    public function getDataHora()
    {
        return $this->data_hora;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getObservacao()
    {
        return $this->observacao;
    }
}