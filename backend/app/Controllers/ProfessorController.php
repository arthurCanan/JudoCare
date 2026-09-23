<?php

namespace App\Controllers;

use App\models\Professor;
use App\Repositories\ProfessorRepository;
use App\Repositories\AcademiaRepository;

class ProfessorController{
    private ProfessorRepository $professorRepository;
    private AcademiaRepository $academiaRepository;

    public function __construct(
        ProfessorRepository $professorRepository,
        AcademiaRepository $academiaRepository
    ){
        $this->academiaRepository = $academiaRepository;
        $this->professorRepository = $professorRepository;
    }

    public function store (int $id_usuario){
        $academia = $this->academiaRepository->findByIdUsuario($id_usuario);

        if(!$academia){
            http_response_code(404);
            echo json_encode(['erro' => 'Academia não encontrada']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if(empty($data['nome'])){
            http_response_code(400);
            echo json_encode(['erro' => 'Dados incompletos']);
            return;
        }

        $professor = new Professor(
            $academia->getIdAcademia(),
            $data['nome'],
            $data['graduacao']?? null,
            $data['especializacao']?? null
        );

        try{
            $id = $this->professorRepository->create($professor);
        } catch(\Exception $e){
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(201);
        echo json_encode(['mensagem' => 'Professor cadastrado com sucesso',
            'id' => $id
        ]); 
    }

    public function update(int $id_usuario, int $id_professor){
        $academia = $this->academiaRepository->findByIdUsuario($id_usuario);

        if(!$academia){
            http_response_code(404);
            echo json_encode(['erro' => 'Academia não encontrada']);
            return;
        }

        $professor = $this->professorRepository->findByIdAndAcademia(
            $id_professor,
            $academia->getIdAcademia()
        );

        if(!$professor){
            http_response_code(404);
            echo json_encode(['erro' => 'Professor não encontrado']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if(empty($data['nome'])){
            http_response_code(403);
            echo json_encode(['erro' => 'Dados incompletos']);
            return;
        }

        $professor->setNome($data['nome']);
        $professor->setGraduacao($data['graduacao'] ?? null);
        $professor->setEspecializacao($data['especializacao'] ?? null);

        try{
            $updated = $this->professorRepository->update($professor);
        } catch(\Exception $e){
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        if(!$updated){
            http_response_code(400);
            echo json_encode(['erro'=> 'Falha ao atualizar professor']);
            return;
        }

        http_response_code(200);
        echo json_encode(['mensagem' => 'Professor atualizado com sucesso']);
    }

    public function destroy(int $id_usuario, int $id_professor){
        $academia = $this->academiaRepository->findByIdUsuario($id_usuario);

        if(!$academia){
            http_response_code(404);
            echo json_encode(['erro' => 'Academia não encontrada']);
            return;
        }

        $professor = $this->professorRepository->findByIdProfessor($id_professor);

        if(!$professor){
            http_response_code(404);
            echo json_encode(['erro' => 'Professor não encontrado']);
            return;
        }

        try{
            $deleted = $this->professorRepository->delete($professor);
        } catch(\Exception $e){
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        if(!$deleted){
            http_response_code(400);
            echo json_encode(['erro' => 'Falha ao deletar professor']);
            return;
        }

        echo json_encode(['mensagem' => 'Professor deletado com sucesso']);
    }

    public function index(int $id_usuario){
        $academia = $this->academiaRepository->findByIdUsuario($id_usuario);

        if(!$academia){
            http_response_code(404);
            echo json_encode(['erro' => 'Academia não encontrada']);
            return;
        }

        try{
            $professores = $this->professorRepository->findAllByIdAcademia($academia->getIdAcademia());
        } catch(\Exception $e){
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        echo json_encode($professores);
    }

    public function show(int $id_usuario, int $id_professor){
        $academia = $this->academiaRepository->findByIdUsuario($id_usuario);

        if(!$academia){
            http_response_code(404);
            echo json_encode(['erro' => 'Academia não encontrada']);
            return;    
        }

        $professor = $this->professorRepository->findByIdAndAcademia($id_professor, $academia->getIdAcademia());

        if(!$professor){
            http_response_code(404);
            echo json_encode(['erro' => 'Professor não encontrado']);
            return;
        }

        echo json_encode($professor);
    }
}