<?php

namespace App\Controllers;

use App\Repositories\AgendaRepository;
use App\Repositories\AcompanhamentoRepository;
use App\Repositories\PsicologoRepository;

class AgendaController
{
    private AgendaRepository $agendaRepository;
    private PsicologoRepository $psicologoRepository;
    private AcompanhamentoRepository $acompanhamentoRepository;

    public function __construct(
        AgendaRepository $agendaRepository,
        PsicologoRepository $psicologoRepository,
        AcompanhamentoRepository $acompanhamentoRepository
    ){
        $this->agendaRepository = $agendaRepository;
        $this->psicologoRepository = $psicologoRepository;
        $this->acompanhamentoRepository = $acompanhamentoRepository;
    }

    // =========================
    // CRIAR SESSÃO
    // =========================
    public function store(int $id_usuario)
    {
        $psicologo = $this->psicologoRepository
            ->findByIdUsuario($id_usuario);

        if(!$psicologo){
            http_response_code(404);

            echo json_encode([
                'erro' => 'Psicólogo não encontrado'
            ]);

            return;
        }

        $data = json_decode(
            file_get_contents('php://input'),
            true
        );

        if(
            empty($data['id_acompanhamento']) ||
            empty($data['data_hora'])
        ){
            http_response_code(400);

            echo json_encode([
                'erro' => 'Dados obrigatórios não enviados'
            ]);

            return;
        }

        $acompanhamento =
            $this->acompanhamentoRepository->findByIdAcompanhamento(
                $data['id_acompanhamento']
            );

        if(!$acompanhamento){
            http_response_code(404);

            echo json_encode([
                'erro' => 'Acompanhamento não encontrado'
            ]);

            return;
        }

        $this->agendaRepository->create(
            $data['id_acompanhamento'],
            $data['data_hora'],
            $data['observacao'] ?? null
        );

        http_response_code(201);

        echo json_encode([
            'mensagem' => 'Sessão criada com sucesso'
        ]);
    }

    // =========================
    // LISTAR AGENDA
    // =========================
    public function index(int $id_usuario)
    {
        $psicologo = $this->psicologoRepository
            ->findByIdUsuario($id_usuario);

        if(!$psicologo){
            http_response_code(404);

            echo json_encode([
                'erro' => 'Psicólogo não encontrado'
            ]);

            return;
        }

        $agenda = $this->agendaRepository
            ->findAllByPsicologo(
                $psicologo->getIdPsicologo()
            );

        echo json_encode($agenda);
    }

    // =========================
    // LISTAR PRÓXIMAS
    // =========================
    public function proximas(int $id_usuario)
    {
        $psicologo = $this->psicologoRepository
            ->findByIdUsuario($id_usuario);

        if(!$psicologo){
            http_response_code(404);

            echo json_encode([
                'erro' => 'Psicólogo não encontrado'
            ]);

            return;
        }

        $agenda = $this->agendaRepository
            ->findProximasByPsicologo(
                $psicologo->getIdPsicologo()
            );

        echo json_encode($agenda);
    }

    // =========================
    // BUSCAR SESSÃO
    // =========================
    public function show(int $id_agenda)
    {
        $agenda = $this->agendaRepository
            ->findById($id_agenda);

        if(!$agenda){
            http_response_code(404);

            echo json_encode([
                'erro' => 'Sessão não encontrada'
            ]);

            return;
        }

        echo json_encode($agenda);
    }

    // =========================
    // ATUALIZAR STATUS
    // =========================
    public function updateStatus(int $id_agenda)
    {
        $data = json_decode(
            file_get_contents('php://input'),
            true
        );

        if(empty($data['status'])){
            http_response_code(400);

            echo json_encode([
                'erro' => 'Status obrigatório'
            ]);

            return;
        }

        $agenda = $this->agendaRepository
            ->findById($id_agenda);

        if(!$agenda){
            http_response_code(404);

            echo json_encode([
                'erro' => 'Sessão não encontrada'
            ]);

            return;
        }

        $this->agendaRepository->updateStatus(
            $id_agenda,
            $data['status']
        );

        echo json_encode([
            'mensagem' => 'Status atualizado'
        ]);
    }

    // =========================
    // ATUALIZAR DATA
    // =========================
    public function updateData(int $id_agenda)
    {
        $data = json_decode(
            file_get_contents('php://input'),
            true
        );

        if(empty($data['data_hora'])){
            http_response_code(400);

            echo json_encode([
                'erro' => 'Data obrigatória'
            ]);

            return;
        }

        $agenda = $this->agendaRepository
            ->findById($id_agenda);

        if(!$agenda){
            http_response_code(404);

            echo json_encode([
                'erro' => 'Sessão não encontrada'
            ]);

            return;
        }

        $this->agendaRepository->updateData(
            $id_agenda,
            $data['data_hora']
        );

        echo json_encode([
            'mensagem' => 'Sessão atualizada'
        ]);
    }

    // =========================
    // DELETAR
    // =========================
    public function destroy(int $id_agenda)
    {
        $agenda = $this->agendaRepository
            ->findById($id_agenda);

        if(!$agenda){
            http_response_code(404);

            echo json_encode([
                'erro' => 'Sessão não encontrada'
            ]);

            return;
        }

        $this->agendaRepository->delete($id_agenda);

        echo json_encode([
            'mensagem' => 'Sessão removida'
        ]);
    }

    // =========================
    // TOTAL DASHBOARD
    // =========================
    public function count(int $id_usuario)
    {
        $psicologo = $this->psicologoRepository
            ->findByIdUsuario($id_usuario);

        if(!$psicologo){
            http_response_code(404);

            echo json_encode([
                'erro' => 'Psicólogo não encontrado'
            ]);

            return;
        }

        $total = $this->agendaRepository
            ->countByPsicologo(
                $psicologo->getIdPsicologo()
            );

        echo json_encode($total);
    }
}