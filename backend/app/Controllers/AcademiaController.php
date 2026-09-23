<?php

namespace App\Controllers;

use App\Repositories\AcademiaRepository;
use App\models\Academia;

class AcademiaController
{
    private AcademiaRepository $academiaRepository;

    public function __construct(
        AcademiaRepository $academiaRepository
    ) {
        $this->academiaRepository = $academiaRepository;
    }

    public function store(int $id_usuario)
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['nome_fantasia'])) {
            http_response_code(400);

            echo json_encode([
                'erro' => 'Nome_fantasia é obrigatório'
            ]);

            return;
        }

        if ($this->academiaRepository->findByIdUsuario($id_usuario)) {

            http_response_code(409);

            echo json_encode([
                'erro' => 'Academia já cadastrada'
            ]);

            return;
        }

        $academia = new Academia(
            $id_usuario,
            $data['nome_fantasia'],
            $data['id_academia'] ?? null,
            $data['endereco'] ?? null,
            $data['cidade'] ?? null,
            $data['telefone'] ?? null
        );

        try {

            $id = $this->academiaRepository->create($academia);

        } catch (\Exception $e) {

            http_response_code(500);

            echo json_encode([
                'erro' => $e->getMessage()
            ]);

            return;
        }

        http_response_code(201);

        echo json_encode([
            'mensagem' => 'Academia cadastrada com sucesso',
            'id_academia' => $id
        ]);
    }

    public function me(int $id_usuario)
    {
        $academia = $this->academiaRepository
            ->findByIdUsuario($id_usuario);

        if (!$academia) {

            http_response_code(404);

            echo json_encode([
                'erro' => 'Academia não registrada'
            ]);

            return;
        }

        http_response_code(200);

        echo json_encode([
            'id_academia' => $academia->getIdAcademia(),
            'nome_fantasia' => $academia->getNomeFantasia(),
            'endereco' => $academia->getEndereco(),
            'cidade' => $academia->getCidade(),
            'telefone' => $academia->getTelefone()
        ]);
    }

    public function show(int $id_academia)
    {
        try {

            $academia = $this->academiaRepository
                ->findByIdAcademia($id_academia);

        } catch (\Exception $e) {

            http_response_code(500);

            echo json_encode([
                'erro' => $e->getMessage()
            ]);

            return;
        }

        if (!$academia) {

            http_response_code(404);

            echo json_encode([
                'erro' => 'Academia não encontrada'
            ]);

            return;
        }

        http_response_code(200);

        echo json_encode([
            'id_academia' => $academia->getIdAcademia(),
            'nome_fantasia' => $academia->getNomeFantasia(),
            'endereco' => $academia->getEndereco(),
            'cidade' => $academia->getCidade(),
            'telefone' => $academia->getTelefone()
        ]);
    }

    public function index()
    {
        try {

            $academias = $this->academiaRepository->findAll();

        } catch (\Exception $e) {

            http_response_code(500);

            echo json_encode([
                'erro' => $e->getMessage()
            ]);

            return;
        }

        http_response_code(200);

        echo json_encode($academias);
    }

    public function update(int $id_usuario)
    {
        $academia = $this->academiaRepository
            ->findByIdUsuario($id_usuario);

        if(!$academia){

            http_response_code(404);

            echo json_encode([
                'erro' => 'Academia não encontrada'
            ]);

            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $academia->setNomeFantasia(
            $data['nome_fantasia'] ?? $academia->getNomeFantasia()
        );

        $academia->setEndereco(
            $data['endereco'] ?? $academia->getEndereco()
        );

        $academia->setCidade(
            $data['cidade'] ?? $academia->getCidade()
        );

        $academia->setTelefone(
            $data['telefone'] ?? $academia->getTelefone()
        );

        try {

            $this->academiaRepository->update($academia);

        } catch (\Exception $e){

            http_response_code(500);

            echo json_encode([
                'erro' => $e->getMessage()
            ]);

            return;
        }

        http_response_code(200);

        echo json_encode([
            'mensagem' => 'Academia atualizada com sucesso'
        ]);
    }

    public function destroy(int $id_academia)
    {
        $academia = $this->academiaRepository
            ->findByIdAcademia($id_academia);

        if(!$academia){

            http_response_code(404);

            echo json_encode([
                'erro' => 'Academia não encontrada'
            ]);

            return;
        }

        try {

            $this->academiaRepository->delete($id_academia);

        } catch (\Exception $e){

            http_response_code(500);

            echo json_encode([
                'erro' => $e->getMessage()
            ]);

            return;
        }

        http_response_code(200);

        echo json_encode([
            'mensagem' => 'Academia removida com sucesso'
        ]);
    }

    public function count()
    {
        try {

            $total = $this->academiaRepository->count();

        } catch (\Exception $e){

            http_response_code(500);

            echo json_encode([
                'erro' => $e->getMessage()
            ]);

            return;
        }

        http_response_code(200);

        echo json_encode([
            'total' => $total
        ]);
    }
}
?>