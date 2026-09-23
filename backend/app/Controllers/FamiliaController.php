<?php

namespace App\Controllers;

use App\models\Familia;
use App\Repositories\FamiliaRepository;

class FamiliaController
{
    private FamiliaRepository $familiaRepository;

    public function __construct(FamiliaRepository $familiaRepository)
    {
        $this->familiaRepository = $familiaRepository;
    }

    public function store($id_usuario)
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['nome_responsavel'])) {
            http_response_code(400);
            echo json_encode(['erro' => 'Nome do responsável é obrigatório']);
            return;
        }

        if ($this->familiaRepository->findByUsuario($id_usuario)) {
            http_response_code(409);
            echo json_encode(['erro' => 'Família já cadastrada']);
            return;
        }

        $familia = new Familia(
            $id_usuario,
            $data['nome_responsavel'],
            $data['telefone'] ?? null,
            $data['cidade'] ?? null,
            $data['necessidades_especiais'] ?? null
        );

        try {
            $id = $this->familiaRepository->create($familia);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(201);
        echo json_encode([
            'mensagem' => 'Família cadastrada com sucesso',
            'id_familia' => $id
        ]);
    }

    public function me(int $id_usuario)
    {
        $familia = $this->familiaRepository->findByUsuario($id_usuario);

        if (!$familia) {
            http_response_code(404);
            echo json_encode(['erro' => 'Família não cadastrada']);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'id_familia' => $familia->getIdFamilia(),
            'nome_responsavel' => $familia->getNomeResponsavel(),
            'telefone' => $familia->getTelefone(),
            'cidade' => $familia->getCidade(),
            'necessidades_especiais' => $familia->getNecessidadesEspeciais()
        ]);
    }

    public function showForCrianca(int $id_crianca)
    {
        try {

            $familia = $this->familiaRepository
                ->findByIdCrianca($id_crianca);

        } catch (\Exception $e){

            http_response_code(500);

            echo json_encode([
                'erro' => $e->getMessage()
            ]);

            return;
        }

        if(!$familia){

            http_response_code(404);

            echo json_encode([
                'erro' => 'Família não encontrada'
            ]);

            return;
        }

        http_response_code(200);

        echo json_encode([
            'id_familia' => $familia->getIdFamilia(),
            'id_usuario' => $familia->getIdUsuario(),
            'nome_responsavel' => $familia->getNomeResponsavel(),
            'telefone' => $familia->getTelefone(),
            'cidade' => $familia->getCidade(),
            'necessidades_especiais' => $familia->getNecessidadesEspeciais()
        ]);

        return;
    }
}
