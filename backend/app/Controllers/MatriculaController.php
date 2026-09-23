<?php

namespace App\Controllers;

use App\Repositories\AcademiaRepository;
use App\Repositories\CriancaRepository;
use App\models\Matricula;
use App\Repositories\MatriculaRepository;

class MatriculaController
{
    private MatriculaRepository $matriculaRepository;
    private AcademiaRepository $academiaRepository;
    private CriancaRepository $criancaRepository;

    public function __construct(
        MatriculaRepository $matriculaRepository,
        AcademiaRepository $academiaRepository,
        CriancaRepository $criancaRepository
    ) {
        $this->matriculaRepository = $matriculaRepository;
        $this->academiaRepository = $academiaRepository;
        $this->criancaRepository = $criancaRepository;
    }

    public function store(
        int $id_usuario,
        int $id_crianca
    ) {
        $academia = $this->academiaRepository->findByIdUsuario($id_usuario);
        if (!$academia) {
            http_response_code(404);
            echo json_encode(['erro' => 'Academia não encontrada']);
            return;
        }

        $crianca = $this->criancaRepository->findByIdCrianca($id_crianca);
        if (!$crianca) {
            http_response_code(404);
            echo json_encode(['erro' => 'Crianca não encontrada']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $matricula = new Matricula(
            $academia->getIdAcademia(),
            $id_crianca,
            $data['data_matricula']?? null,
            $data['status']?? null
        );

        try {
            $id = $this->matriculaRepository->create($matricula);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(201);
        echo json_encode([
            'mensagem' => 'Matricula registrada com sucesso',
            'id_matricula' => $id
        ]);
        return;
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
            $matriculas = $this->matriculaRepository->findAllByIdAcademia($academia->getIdAcademia());
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(200);
        echo json_encode($matriculas);
        return;
    }

    public function show(int $id_matricula)
    {
        try{
            $matricula = $this->matriculaRepository->findByIdMatricula($id_matricula);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        if (!$matricula) {
            http_response_code(404);
            echo json_encode(['erro' => 'Matrícula não encontrada']);
            return;
        }

        http_response_code(200);
        echo json_encode($matricula);
        return;
    }

    public function update(int $id_matricula){
        $matricula = $this->matriculaRepository->findByIdMatricula($id_matricula);

        if(!$matricula){
            http_response_code(404);
            echo json_encode(['erro'=> 'Matricula não encontrada']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        
        if(\array_key_exists('status', $data)){
            $matricula->setStatus($data['status']);
        }

        try{
           $updated = $this->matriculaRepository->update($matricula);
        } catch(\Exception $e){
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        if(!$updated){
            http_response_code(400);
            echo json_encode(['erro' => 'Falha ao atualizar matrícula']);
            return;
        }

        http_response_code(200);
        echo json_encode(['mensagem' => 'Matricula atualizada com sucesso']);   
        return;
    }

    public function indexRecentes(int $id_usuario)
    {
        $academia = $this->academiaRepository->findByIdUsuario($id_usuario);
        if (!$academia) {
            http_response_code(404);
            echo json_encode(['erro' => 'Academia não encontrada']);
            return;
        }

        try {
            $matriculas = $this->matriculaRepository->findRecentesForAcademia($academia->getIdAcademia());
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(200);
        echo json_encode($matriculas);
        return;

    }

    public function count(int $id_usuario){
        $academia = $this->academiaRepository->findByIdUsuario($id_usuario);

        if (!$academia) {
            http_response_code(404);
            echo json_encode(['erro'=> 'Academia não encontrada']);
            return;
        }

        try {
            $matriculas = $this->matriculaRepository->countMatriculas($academia->getIdAcademia());
        } catch (\Exception $e) {
            http_response_code(500);    
            echo json_encode(['erro'=> $e->getMessage()]);
            return;
        }

        http_response_code(200);
        echo json_encode($matriculas);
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

            $matricula = $this->matriculaRepository
                ->findByIdCrianca($id_crianca);

        } catch (\Exception $e){

            http_response_code(500);

            echo json_encode([
                'erro' => $e->getMessage()
            ]);

            return;
        }

        http_response_code(200);

        echo json_encode($matricula ?? []);

        return;
    }
}