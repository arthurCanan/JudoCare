<?php

namespace App\Controllers;

use App\models\Crianca;
use App\Repositories\CriancaRepository;
use App\Repositories\FamiliaRepository;
use App\Repositories\PsicologoRepository;
use App\Repositories\AcademiaRepository;
use App\Repositories\UsuarioRepository;

class CriancaController
{
    private CriancaRepository $criancaRepository;
    private FamiliaRepository $familiaRepository;
    private PsicologoRepository $psicologoRepository;
    private AcademiaRepository $academiaRepository; 
    private UsuarioRepository $usuarioRepository;

    public function __construct(
        CriancaRepository $criancaRepository,
        FamiliaRepository $familiaRepository,
        PsicologoRepository $psicologoRepository,
        AcademiaRepository $academiaRepository,
        UsuarioRepository $usuarioRepository
    ) {
        $this->criancaRepository = $criancaRepository;
        $this->familiaRepository = $familiaRepository;
        $this->psicologoRepository = $psicologoRepository;
        $this->academiaRepository = $academiaRepository;
        $this->usuarioRepository = $usuarioRepository;
    }

    // store == INSERT
    public function store(int $id_usuario)
    {
        $familia = $this->familiaRepository->findByUsuario($id_usuario);

        if (!$familia) {
            http_response_code(404);
            echo json_encode(['erro' => 'Família não encontrada']);
            return;
        }

        $id_familia = $familia->getIdFamilia();

        $data = json_decode(file_get_contents('php://input'), true);

        if (
            empty($data['nome']) ||
            empty($data['data_nascimento'])
        ) {
            http_response_code(400);
            echo json_encode(['erro' => 'Dados Incompletos']);
            return;
        }

        $crianca = new Crianca(
            $id_familia,
            $data['nome'],
            $data['data_nascimento'],
            $data['diagnostico'] ?? null
        );

        try {
            $id = $this->criancaRepository->create($crianca);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }


        http_response_code(201);
        echo json_encode([
            'mensagem' => 'Criança cadastrada com sucesso',
            'id_crianca' => $id
        ]);
        return;
    }

    // index == SELECT todas crianças
 public function index(int $id_usuario)
{
    $tipo_usuario = $this->usuarioRepository
        ->findById($id_usuario)
        ->getTipoUsuario();

    $usuario = $this->defineTipoUsuario(
        $id_usuario,
        $tipo_usuario
    );

    if (!$usuario) {
        http_response_code(404);

        echo json_encode([
            'erro' => 'Usuário não encontrado'
        ]);

        return;
    }

    $criancas = $this->defineIndexForUsuario(
        $tipo_usuario,
        $usuario
    );

    echo json_encode($criancas);
}
    // show == SELECT criança específica
    public function show(int $id_usuario, int $id_crianca)
    {
        $tipo_usuario = $this->usuarioRepository->findById($id_usuario)->getTipoUsuario();

        $usuario = $this->defineTipoUsuario($id_usuario, $tipo_usuario);

        if (!$usuario) {
            http_response_code(404);
            echo json_encode(['erro' => 'Usuário não encontrado']);
            return;
        }

        $crianca = $this->defineShowForUsuario($tipo_usuario, $id_crianca);

        if (!$crianca) {
            http_response_code(404);
            echo json_encode(['erro' => 'Criança não encontrada']);
            return;
        }

        echo json_encode($crianca);
    }

    // update == UPDATE criança específica
    public function update(int $id_usuario, int $id_crianca)
    {
        $familia = $this->familiaRepository->findByUsuario($id_usuario);

        if (!$familia) {
            http_response_code(404);
            echo json_encode(['erro' => 'Família não encontrada']);
            return;
        }

        $crianca = $this->criancaRepository->findByIdAndFamilia(
            $familia->getIdFamilia(),
            $id_crianca
        );

        if (!$crianca) {
            http_response_code(404);
            echo json_encode(['erro' => 'Criança não encontrada']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (
            empty($data['nome']) ||
            empty($data['data_nascimento'])
        ) {
            http_response_code(400);
            echo json_encode(['erro' => 'Dados incompletos/inválidos']);
            return;
        }

        $crianca->setNome($data['nome']);
        $crianca->setDataNascimento($data['data_nascimento']);
        $crianca->setDiagnostico($data['diagnostico'] ?? null);

        $updated = $this->criancaRepository->update($crianca);

        if (!$updated) {
            http_response_code(400);
            echo json_encode(['erro' => 'Nenhuma alteração realizada']);
            return;
        }

        echo json_encode(['mensagem' => 'Criança atualizada com sucesso']);
    }

    // destroy == DELETE criança específica
    public function destroy(int $id_usuario, int $id_crianca)
    {
        $familia = $this->familiaRepository->findByUsuario($id_usuario);

        if (!$familia) {
            http_response_code(404);
            echo json_encode(['erro' => 'Família não encontrada']);
            return;
        }

        $deleted = $this->criancaRepository->delete(
            $id_crianca,
            $familia->getIdFamilia()
        );

        if (!$deleted) {
            http_response_code(404);
            echo json_encode(['erro' => 'Criança não encontrada']);
            return;
        }

        echo json_encode(['mensagem' => 'Criança removida com sucesso']);
    }

    public function defineTipoUsuario(int $id_usuario, string $tipo_usuario){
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

    public function defineShowForUsuario(string $tipo_usuario, int $id_crianca){
        if($tipo_usuario == 'PSICOLOGO'){
            return $this->criancaRepository->findByIdCriancaForPsicologo($id_crianca);
        }

        if($tipo_usuario == 'FAMILIA'){
            return $this->criancaRepository->findByIdCrianca($id_crianca);
        }

        if($tipo_usuario == 'ACADEMIA'){
            return $this->criancaRepository->findByIdCriancaForAcademia($id_crianca);
        }

        return null;
    }

    public function defineIndexForUsuario(
        string $tipo_usuario,
        $usuario
    ){
        if($tipo_usuario == 'PSICOLOGO'){
            return $this->criancaRepository
                ->findAllForPsicologo(
                    $usuario->getIdPsicologo()
                );
        }

        if($tipo_usuario == 'FAMILIA'){
            return $this->criancaRepository
                ->findAllByFamilia(
                    $usuario->getIdFamilia()
                );
        }

        /*if($tipo_usuario == 'ACADEMIA'){
            return $this->criancaRepository
                ->findAllForAcademia(
                    $usuario->getIdAcademia()
                );
        }*/

        return [];
    }
}
