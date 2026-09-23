<?php

namespace App\Controllers;

use App\models\Psicologo;
use App\Repositories\PsicologoRepository;

class PsicologoController
{
    private PsicologoRepository $psicologoRepository;

    public function __construct(PsicologoRepository $psicologoRepository)
    {
        $this->psicologoRepository = $psicologoRepository;
    }

    public function store(int $id_usuario)
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (
            empty($data['nome']) ||
            empty($data['crp'])
        ) {
            http_response_code(400);
            echo json_encode(['erro' => 'Nome e CRP são obrigatórios']);
            return;
        }

        if (
            $this->psicologoRepository->findByIdUsuario($id_usuario)
        ) {
            http_response_code(409);
            echo json_encode(['erro' => 'Psicólogo já cadastrado']);
            return;
        }

        $psicologo = new Psicologo(
            $id_usuario,
            $data['crp'],
            $data['nome'],
            $data['id_psicologo']?? null,
            $data['especialidades'] ?? null,
            $data['cidade'] ?? null
        );

        try {
            $id = $this->psicologoRepository->create($psicologo);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()]);
            return;
        }

        http_response_code(201);
        echo json_encode([
            'mensagem' => 'Psicólogo cadastrado com sucesso',
            'id_psicologo' => $id
        ]);
    }

    public function me(int $id_usuario)
    {
        $psicologo = $this->psicologoRepository->findByIdUsuario($id_usuario);

        if (!$psicologo) {
            http_response_code(404);
            echo json_encode(['erro' => 'Psicologo não encontrado']);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'id_psicologo' => $psicologo->getIdPsicologo(),
            'nome' => $psicologo->getNome(),
            'crp' => $psicologo->getCrp(),
            'especialidade' => $psicologo->getEspecialidade(),
            'cidade' => $psicologo->getCidade()
        ]);
    }
}
