<?php

namespace App\Controllers;

use App\models\Acompanhamento;
use App\Repositories\AcompanhamentoRepository;
use App\Repositories\CriancaRepository;
use App\Repositories\PsicologoRepository;
use App\Repositories\FamiliaRepository;
use App\Repositories\AcademiaRepository;


class AcompanhamentoController
{
    private AcompanhamentoRepository $acompanhamentoRepository;
    private PsicologoRepository $psicologoRepository;
    private CriancaRepository $criancaRepository;
    private FamiliaRepository $familiaRepository;
    private AcademiaRepository $academiaRepository;

    public function __construct(
        AcompanhamentoRepository $acompanhamentoRepository,
        PsicologoRepository $psicologoRepository,
        CriancaRepository $criancaRepository,
        FamiliaRepository $familiaRepository,
        AcademiaRepository $academiaRepository
    ) {
        $this->acompanhamentoRepository = $acompanhamentoRepository;
        $this->criancaRepository = $criancaRepository;
        $this->psicologoRepository = $psicologoRepository;
        $this->academiaRepository = $academiaRepository;
        $this->familiaRepository = $familiaRepository;
    }

    public function store(
        int $id_usuario,
        int $id_crianca
    ) {
        $psicologo = $this->psicologoRepository->findByIdUsuario($id_usuario);
        if (!$psicologo) {
            http_response_code(404);
            echo json_encode(['erro' => 'Psicologo não encontrado']);
            return;
        }

        $crianca = $this->criancaRepository->findByIdCrianca($id_crianca);
        if (!$crianca) {
            http_response_code(404);
            echo json_encode(['erro' => 'Criança não encontrada']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (
            empty($data['descricao']) ||
            empty($data['data_inicio'])
        ) {
            http_response_code(400);
            echo json_encode(['erro' => 'Dados Incompletos']);
            return;
        }

        $acompanhamento = new Acompanhamento(
            $id_crianca,
            $psicologo->getIdPsicologo(),
            $data['descricao'],
            $data['data_inicio'],
            $data['observacao'] ?? null
        );

        try {
            $id = $this->acompanhamentoRepository->create($acompanhamento);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(201);
        echo json_encode([
            'mensagem' => 'Acompanhamento cadastrado com sucesso',
            'id_acompanhamento' => $id
        ]);
        return;
    }

    public function index(int $id_usuario, string $tipo_usuario){
        $usuario = $this->defineTipoUsuario($tipo_usuario, $id_usuario);
        if (!$usuario) {
            http_response_code(404);
            echo json_encode(['erro' => 'Usuário não encontrado']);
            return;
        }

        try{
            $acompanhamentos = $this->defineIndexForUsuario($tipo_usuario, $id_usuario);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        if(!$acompanhamentos){
            http_response_code(400);
            echo json_encode(['erro' => 'Falha ao obter acompanhamentos']);
            return;
        }
        

        http_response_code(200);
        echo json_encode($acompanhamentos);
        return;
    }

    public function show(int $id_acompanhamento, string $tipo_usuario){
        try{
            $acompanhamento = $this->acompanhamentoRepository->findByIdAcompanhamento($id_acompanhamento);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        if(!$acompanhamento){
            http_response_code(404);
            echo json_encode(['erro' => 'Acompanhamento não encontrado']);
            return;
        }
        
        $acompanhamento = $this->restringeSelectsPorTipoUsuario($acompanhamento, $tipo_usuario);

        http_response_code(200);
        echo json_encode($acompanhamento);
        return;
    }

    public function update(int $id_acompanhamento){
        $acompanhamento = $this->acompanhamentoRepository->findByIdAcompanhamento($id_acompanhamento);
        if(!$acompanhamento){
            http_response_code(404);
            echo json_encode(['erro' => 'Acompanhamento não encontrado']);
            return;
        }

        if($acompanhamento->getStatus() == 'CONCLUIDO'){
            http_response_code(409);
            echo json_encode(['erro' => 'Acompanhamento já está concluído e não pode ser alterado']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        //var_dump($data);
        //exit;

        if(
            \array_key_exists('status', $data) && 
            $data['status'] == 'CONCLUIDO')
        {
            $acompanhamento->setStatus($data['status']);
            $acompanhamento->setDataFim(date('Y-m-d'));
        }    

        if(\array_key_exists('descricao', $data)){
            $acompanhamento->setDescricao($data['descricao']);   
        }

        if(\array_key_exists('observacoes', $data)){
            $acompanhamento->setObservacoes($data['observacoes']);   
        }

        try {
            $updated = $this->acompanhamentoRepository->update($acompanhamento);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        if(!$updated){
            http_response_code(400);
            echo json_encode(['erro' => 'Falha ao atualizar acompanhamento']);
            return;
        }

        http_response_code(200);
        echo json_encode(['mensagem' => 'Acompanhamento atualizado com sucesso']);
        return;
    }

    
    public function restringeSelectsPorTipoUsuario(Acompanhamento $acompanhamento, string $tipo_usuario){
        return match ($tipo_usuario) {

        'PSICOLOGO' => [
            'id_acompanhamento' => $acompanhamento->getIdAcompanhamento(),
            'id_crianca'        => $acompanhamento->getIdCrianca(),
            'id_psicologo'      => $acompanhamento->getIdPsicologo(),
            'descricao'         => $acompanhamento->getDescricao(),
            'observacoes'       => $acompanhamento->getObservacoes(),
            'data_inicio'       => $acompanhamento->getDataInicio(),
            'data_fim'          => $acompanhamento->getDataFim(),
            'status'            => $acompanhamento->getStatus(),
        ],

        'FAMILIA' => [
            'id_acompanhamento' => $acompanhamento->getIdAcompanhamento(),
            'id_crianca'        => $acompanhamento->getIdCrianca(),
            'id_psicologo'      => $acompanhamento->getIdPsicologo(),
            'data_inicio'       => $acompanhamento->getDataInicio(),
            'data_fim'          => $acompanhamento->getDataFim(),
            'status'            => $acompanhamento->getStatus(),
        ],

        'ACADEMIA' => [
            'id_crianca' => $acompanhamento->getIdCrianca(),
            'status'     => $acompanhamento->getStatus(),
        ],

        default => []
        };
    }

    public function defineTipoUsuario(string $tipo_usuario, int $id_usuario){
        if($tipo_usuario == 'PSICOLOGO'){
            return $this->psicologoRepository->findByIdUsuario($id_usuario);
        }

        if($tipo_usuario == 'FAMILIA'){
            return $this->familiaRepository->findByUsuario($id_usuario);
        }

        if($tipo_usuario == 'ACADEMIA'){
            return $this->academiaRepository->findByIdUsuario($id_usuario);
        }

        return null;
    }

    public function getId($tipo_usuario, $id_usuario){
        if($tipo_usuario == 'PSICOLOGO') {
            $id = $this->psicologoRepository->findByIdUsuario($id_usuario)->getIdPsicologo();
        }

        if($tipo_usuario == 'FAMILIA') {
            $id = $this->familiaRepository->findByUsuario($id_usuario)->getIdFamilia();
        }

        if($tipo_usuario == 'ACADEMIA') {
            $id = $this->academiaRepository->findByIdUsuario($id_usuario)->getIdAcademia();
        }

        return $id;
    }

    public function defineIndexForUsuario(string $tipo_usuario, int $id_usuario){
        if($tipo_usuario == 'PSICOLOGO'){
            return $this->acompanhamentoRepository->findAllByPsicologo($this->getId($tipo_usuario, $id_usuario));
        }

        if($tipo_usuario == 'FAMILIA'){
            return $this->acompanhamentoRepository->findAllByIdCriancaForFamilia($this->getId($tipo_usuario, $id_usuario));
        }

        if($tipo_usuario == 'ACADEMIA'){
            return $this->acompanhamentoRepository->findAllByIdCriancaForAcademia($this->getId($tipo_usuario, $id_usuario));
        }

        return null;
    }

    public function defineRecentesForUsuario(string $tipo_usuario, int $id_usuario){
        if($tipo_usuario == 'PSICOLOGO'){
            return $this->acompanhamentoRepository->findRecentesForPsicologo($this->getId($tipo_usuario, $id_usuario));
        }

        if($tipo_usuario == 'FAMILIA'){
            return $this->acompanhamentoRepository->findRecentesForFamilia($this->getId($tipo_usuario, $id_usuario));
        }

        if($tipo_usuario == 'ACADEMIA'){
            return $this->acompanhamentoRepository->findRecentesForAcademia($this->getId($tipo_usuario, $id_usuario));
        }

        return null;
    }

    public function indexRecentes(int $id_usuario, string $tipo_usuario){
        $usuario = $this->defineTipoUsuario($tipo_usuario, $id_usuario);
        if (!$usuario) {
            http_response_code(404);
            echo json_encode(['erro' => 'Usuário não encontrado']);
            return;
        }

        try{
            $acompanhamentos = $this->defineRecentesForUsuario($tipo_usuario, $id_usuario);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(200);
        echo json_encode($acompanhamentos ?? []);
        return;
    }

    public function count($id_usuario){
        $psicologo = $this->psicologoRepository->findByIdUsuario($id_usuario);
        if (!$psicologo) {
            http_response_code(404);
            echo json_encode(['erro' => 'Psicologo não encontrado']);
            return;
        }

        try{
            $quant_acompanhamentos = $this->acompanhamentoRepository->countAcompanhamentosByPsicologo($psicologo->getIdPsicologo());
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(200);
        echo json_encode($quant_acompanhamentos);
        return;
    }

    public function showForCrianca(int $id_crianca){

        $crianca = $this->criancaRepository->findByIdCrianca($id_crianca);

        if(!$crianca){
            http_response_code(404);

            echo json_encode([
                'erro' => 'Criança não encontrada'
            ]);

            return;
        }

        try{
            $acompanhamento = $this->acompanhamentoRepository
                ->findByIdCrianca($id_crianca);

        } catch (\Exception $e){

            http_response_code(500);

            echo json_encode([
                'erro' => $e->getMessage()
            ]);

            return;
        }

        if(!$acompanhamento){

            http_response_code(404);

            echo json_encode([
                'erro' => 'Acompanhamento não encontrado'
            ]);

            return;
        }

        http_response_code(200);

        echo json_encode($acompanhamento);

        return;
    }
}
