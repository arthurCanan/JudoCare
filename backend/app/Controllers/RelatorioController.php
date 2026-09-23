<?php

namespace App\Controllers;

use App\models\Relatorio;
use App\Repositories\RelatorioRepository;
use App\Repositories\AcompanhamentoRepository;
use App\Repositories\PsicologoRepository;
use App\Repositories\CriancaRepository;
use App\Repositories\FamiliaRepository;
use App\Repositories\AcademiaRepository;

class RelatorioController
{
    private RelatorioRepository $relatorioRepository;
    private AcompanhamentoRepository $acompanhamentoRepository;
    private PsicologoRepository $psicologoRepository;
    private CriancaRepository $criancaRepository;
    private FamiliaRepository $familiaRepository;
    private AcademiaRepository $academiaRepository;

    public function __construct(
        RelatorioRepository $relatorioRepository,
        AcompanhamentoRepository $acompanhamentoRepository,
        PsicologoRepository $psicologoRepository,
        CriancaRepository $criancaRepository,
        FamiliaRepository $familiaRepository,
        AcademiaRepository $academiaRepository
    ) {
        $this->relatorioRepository = $relatorioRepository;
        $this->acompanhamentoRepository = $acompanhamentoRepository;
        $this->psicologoRepository = $psicologoRepository;
        $this->criancaRepository = $criancaRepository;
        $this->familiaRepository = $familiaRepository;
        $this->academiaRepository = $academiaRepository;
    }

    public function store(int $id_usuario, int $id_acompanhamento)
    {
        $psicologo = $this->psicologoRepository->findByIdUsuario($id_usuario);

        if (!$psicologo) {
            http_response_code(404);
            echo json_encode(['erro' => 'Psicólogo não encontrado']);
            return;
        }

        $acompanhamento = $this->acompanhamentoRepository->findByIdAcompanhamento($id_acompanhamento);

        if (!$acompanhamento) {
            http_response_code(404);
            echo json_encode(['erro' => 'Acompanhamento não encontrado']);
            return;
        }

        if ($acompanhamento->getIdPsicologo() !== $psicologo->getIdPsicologo()) {
            http_response_code(403);
            echo json_encode(['erro' => 'Este acompanhamento não pertence a você']);
            return;
        }

        if ($acompanhamento->getStatus() === 'CONCLUIDO') {
            http_response_code(409);
            echo json_encode(['erro' => 'Acompanhamento concluído']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['titulo']) || empty($data['descricao']) || empty($data['conteudo'])) {
            http_response_code(400);
            echo json_encode(['erro' => 'Título, descrição e conteúdo são obrigatórios']);
            return;
        }

        $relatorio = new Relatorio(
            $id_acompanhamento,
            $data['titulo'],
            $data['descricao'],
            $data['conteudo'],
            $data['observacoes'] ?? null,
            $data['atencao'] ?? null,
            $data['interacao_social'] ?? null,
            $data['controle_emocional'] ?? null,
            $data['comunicacao'] ?? null,
            $data['status'] ?? 'rascunho',
            $data['data_relatorio'] ?? null
        );

        try {
            $id = $this->relatorioRepository->create($relatorio);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(201);
        echo json_encode([
            'mensagem' => 'Relatório criado com sucesso',
            'id_relatorio' => $id
        ]);
    }

    public function index(
        string $tipo_usuario,
        int $id_usuario
    ): void
    {
        $relatorios = $this->defineIndexForUsuario(
            $tipo_usuario,
            $id_usuario
        );

        if ($relatorios === null) {
            http_response_code(404);

            echo json_encode([
                'erro' => 'Usuário não encontrado'
            ]);

            return;
        }

        echo json_encode($relatorios);
    }

    public function show(int $id_relatorio, string $tipo_usuario, int $id_usuario)
    {
        $relatorio = $this->relatorioRepository->findByIdRelatorio($id_relatorio);

        if (!$relatorio) {
            http_response_code(404);
            echo json_encode(['erro' => 'Relatório não encontrado']);
            return;
        }

        $dados = $this->restringeCamposRelatorio($relatorio, $tipo_usuario);

        if (empty($dados)) {
            http_response_code(403);
            echo json_encode(['erro' => 'Acesso negado']);
            return;
        }

        echo json_encode($dados);
    }

    public function update(int $id_relatorio, int $id_usuario)
    {
        $psicologo = $this->psicologoRepository->findByIdUsuario($id_usuario);

        if (!$psicologo) {
            http_response_code(404);
            echo json_encode(['erro' => 'Psicólogo não encontrado']);
            return;
        }

        $relatorio = $this->relatorioRepository->findByIdRelatorio($id_relatorio);

        if (!$relatorio) {
            http_response_code(404);
            echo json_encode(['erro' => 'Relatório não encontrado']);
            return;
        }

        $acompanhamento = $this->acompanhamentoRepository->findByIdAcompanhamento($relatorio['id_acompanhamento']);

        if ($acompanhamento->getIdPsicologo() !== $psicologo->getIdPsicologo()) {
            http_response_code(403);
            echo json_encode(['erro' => 'Sem permissão']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $relatorioObj = new Relatorio(
            $relatorio['id_acompanhamento'],
            $data['titulo'] ?? $relatorio['titulo'],
            $data['descricao'] ?? $relatorio['descricao'],
            $data['conteudo'] ?? $relatorio['conteudo'],
            $data['observacoes'] ?? $relatorio['observacoes'],
            $data['atencao'] ?? $relatorio['atencao'],
            $data['interacao_social'] ?? $relatorio['interacao_social'],
            $data['controle_emocional'] ?? $relatorio['controle_emocional'],
            $data['comunicacao'] ?? $relatorio['comunicacao'],
            $data['status'] ?? $relatorio['status'],
            $relatorio['data_relatorio'],
            $id_relatorio
        );

        $updated = $this->relatorioRepository->update($relatorioObj);

        if (!$updated) {
            http_response_code(400);
            echo json_encode(['erro' => 'Falha ao atualizar']);
            return;
        }

        echo json_encode(['mensagem' => 'Atualizado com sucesso']);
    }

    public function destroy(int $id_relatorio, int $id_usuario)
    {
        $psicologo = $this->psicologoRepository->findByIdUsuario($id_usuario);

        if (!$psicologo) {
            http_response_code(404);
            echo json_encode(['erro' => 'Psicólogo não encontrado']);
            return;
        }

        $relatorio = $this->relatorioRepository->findByIdRelatorio($id_relatorio);

        if (!$relatorio) {
            http_response_code(404);
            echo json_encode(['erro' => 'Relatório não encontrado']);
            return;
        }

        $acompanhamento = $this->acompanhamentoRepository->findByIdAcompanhamento($relatorio['id_acompanhamento']);

        if ($acompanhamento->getIdPsicologo() !== $psicologo->getIdPsicologo()) {
            http_response_code(403);
            echo json_encode(['erro' => 'Sem permissão']);
            return;
        }

        $deleted = $this->relatorioRepository->delete($id_relatorio);

        if (!$deleted) {
            http_response_code(400);
            echo json_encode(['erro' => 'Falha ao deletar']);
            return;
        }

        echo json_encode(['mensagem' => 'Deletado com sucesso']);
    }

    private function restringeCamposRelatorio($relatorio, string $tipo_usuario): array
    {
        $dados = is_array($relatorio) ? $relatorio : $relatorio->jsonSerialize();


        return match ($tipo_usuario) {
            'PSICOLOGO' => $dados,

            'FAMILIA' => $dados,

            'ACADEMIA' => [
                'id_relatorio' => $dados['id_relatorio'],
                'id_acompanhamento' => $dados['id_acompanhamento'],
                'titulo' => $dados['titulo'],
                'descricao' => $dados['descricao'],
                'observacoes' => $dados['observacoes'],
                'atencao' => $dados['atencao'],
                'interacao_social' => $dados['interacao_social'],
                'controle_emocional' => $dados['controle_emocional'],
                'comunicacao' => $dados['comunicacao'],

                'nome_crianca' => $dados['nome_crianca'] ?? null,
                'nome_psicologo' => $dados['nome_psicologo'] ?? null,

                'status_relatorio' => $dados['status_relatorio'] ?? $dados['status'] ?? null,

                'data_relatorio' => $dados['data_relatorio'],
                'created_at' => $dados['created_at'],
                'updated_at' => $dados['updated_at']
            ],

            default => []
        };
    }

    private function defineIndexForUsuario(
        string $tipo_usuario,
        int $id_usuario
    ): ?array
    {
        if ($tipo_usuario === 'PSICOLOGO') {

            $psicologo = $this->psicologoRepository
                ->findByIdUsuario($id_usuario);

            if (!$psicologo) {
                return null;
            }

            return $this->relatorioRepository
                ->findAllByPsicologo(
                    $psicologo->getIdPsicologo()
                );
        }

        if ($tipo_usuario === 'FAMILIA') {

            $familia = $this->familiaRepository
                ->findByUsuario($id_usuario);

            if (!$familia) {
                return null;
            }

            return $this->relatorioRepository
                ->findAllByFamilia(
                    $familia->getIdFamilia()
                );
        }

        if ($tipo_usuario === 'ACADEMIA') {

            $academia = $this->academiaRepository
                ->findByIdUsuario($id_usuario);

            if (!$academia) {
                return null;
            }

            return $this->relatorioRepository
                ->findAllByAcademia(
                    $academia->getIdAcademia()
                );
        }

        return null;
    }
}