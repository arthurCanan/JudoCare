<?php

namespace App\Controllers;

use App\models\Solicitacao_matricula;
use App\Repositories\MatriculaRepository;
use App\Repositories\SolicitacaoRepository;
use App\Repositories\CriancaRepository;
use App\Repositories\AcademiaRepository;
use App\Repositories\FamiliaRepository;
use App\models\Matricula;

class SolicitacaoController
{
    private SolicitacaoRepository $solicitacaoRepository;
    private CriancaRepository $criancaRepository;
    private AcademiaRepository $academiaRepository;
    private FamiliaRepository $familiaRepository;
    private MatriculaRepository $matriculaRepository;

    public function __construct(
        SolicitacaoRepository $solicitacaoRepository,
        CriancaRepository $criancaRepository,
        AcademiaRepository $academiaRepository,
        FamiliaRepository $familiaRepository,
        MatriculaRepository $matriculaRepository
    ) {
        $this->solicitacaoRepository = $solicitacaoRepository;
        $this->criancaRepository = $criancaRepository;
        $this->academiaRepository = $academiaRepository;
        $this->familiaRepository = $familiaRepository;
        $this->matriculaRepository = $matriculaRepository;
    }

    public function store(int $id_usuario)
    {
        $familia = $this->familiaRepository->findByUsuario($id_usuario);

        if (!$familia) {
            http_response_code(404);
            echo json_encode(['erro' => 'Família não encontrada']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['id_crianca']) || empty($data['id_academia'])) {
            http_response_code(400);
            echo json_encode(['erro' => 'Dados incompletos']);
            return;
        }

        $crianca = $this->criancaRepository->findByIdCrianca($data['id_crianca']);

        if (!$crianca) {
            http_response_code(404);
            echo json_encode(['erro' => 'Criança não encontrada']);
            return;
        }

        $academia = $this->academiaRepository->findByIdAcademia($data['id_academia']);

        if (!$academia) {
            http_response_code(404);
            echo json_encode(['erro' => 'Academia não encontrada']);
            return;
        }

        $solicitacao = new Solicitacao_matricula(
            $data['id_crianca'],
            $data['id_academia'],
            $data['status_solicitacao'] ?? 'PENDENTE',
            date('Y-m-d'),
            null,
            $data['observacao'] ?? null
        );

        try {
            $id = $this->solicitacaoRepository->create($solicitacao);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(201);
        echo json_encode([
            'mensagem' => 'Solicitação criada com sucesso',
            'id_solicitacao' => $id
        ]);
    }

    public function show(int $id_solicitacao)
    {
        try {
            $solicitacao = $this->solicitacaoRepository->findById($id_solicitacao);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        if (!$solicitacao) {
            http_response_code(404);
            echo json_encode(['erro' => 'Solicitação não encontrada']);
            return;
        }

        http_response_code(200);
        echo json_encode($solicitacao);
    }

    public function index(int $id_usuario)
    {
        $academia = $this->academiaRepository->findByIdUsuario($id_usuario);

        if (!$academia) {
            http_response_code(404);
            echo json_encode(['erro' => 'Academia não encontrada']);
            return;
        }

        try {
            $solicitacoes = $this->solicitacaoRepository
                ->findAllPendentesByAcademia($academia->getIdAcademia());
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(200);
        echo json_encode($solicitacoes ?? []);
    }

    public function indexFamilia(int $id_usuario)
    {
        $familia = $this->familiaRepository->findByUsuario($id_usuario);

        if (!$familia) {
            http_response_code(404);
            echo json_encode(['erro' => 'Família não encontrada']);
            return;
        }

        try {
            $solicitacoes = $this->solicitacaoRepository
                ->findAllByFamilia($familia->getIdFamilia());
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(200);
        echo json_encode($solicitacoes ?? []);
    }

    public function updateStatus(int $id_solicitacao)
    {
        $solicitacao = $this->solicitacaoRepository->findById($id_solicitacao);

        if (!$solicitacao) {
            http_response_code(404);
            echo json_encode(['erro' => 'Solicitação não encontrada']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['status_solicitacao'])) {
            http_response_code(400);
            echo json_encode(['erro' => 'Status não informado']);
            return;
        }

        $status = $data['status_solicitacao'];
        $motivo = $data['motivo_recusa'] ?? null;

        // 🔥 regra: recusa exige motivo
        if ($status === 'RECUSADA' && empty($motivo)) {
            http_response_code(400);
            echo json_encode(['erro' => 'Informe o motivo da recusa']);
            return;
        }

        try {
            $updated = $this->solicitacaoRepository->updateStatus(
                $id_solicitacao,
                $status,
                $motivo
            );
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        if (!$updated) {
            http_response_code(400);
            echo json_encode(['erro' => 'Falha ao atualizar status']);
            return;
        }

        try {
            if ($status === 'APROVADA') {

                $matricula = new Matricula(
                    $solicitacao->getIdAcademia(),
                    $solicitacao->getIdCrianca(),
                    date('Y-m-d'),
                    'ATIVA'
                );

                $this->matriculaRepository->create($matricula);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'mensagem' => 'Status atualizado com sucesso'
        ]);
    }
}