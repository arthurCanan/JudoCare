<?php

namespace App\Controllers;

use App\models\Usuario;
use App\Repositories\UsuarioRepository;

use Firebase\JWT\Key;
use Exception;

use Firebase\JWT\JWT;

class AuthController
{
    private $usuarioRepository;

    public function __construct()
    {
        $this->usuarioRepository = new UsuarioRepository();
    }

    public function register()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (
            empty($data['tipo_usuario']) ||
            empty($data['nome']) ||
            empty($data['email']) ||
            empty($data['senha'])
        ) {
            http_response_code(400);
            echo json_encode(['erro' => 'Dados Incompletos']);
            return;
        }

        if ($this->usuarioRepository->findByEmail($data['email'])) {
            http_response_code(409);
            echo json_encode(['mensagem' => 'Email já cadastrado']);
            return;
        }

        $usuario = new Usuario(
            $data['tipo_usuario'],
            $data['nome'],
            $data['email'],
            $data['senha']
        );

        $this->usuarioRepository->create($usuario);

        http_response_code(201);
        echo json_encode([
            'mensagem' => 'Usuário cadastrado com sucesso', 
            'usuario' => [
                'id_usuario' => $usuario->getIdUsuario(),
                'tipo_usuario' => $usuario->getTipoUsuario(),
                'nome' => $usuario->getNome(),
                'email' => $usuario->getEmail()
            ]
        ]);
    }

    public function login()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (
            empty($data['email']) ||
            empty($data['senha'])
        ) {
            http_response_code(400);
            echo json_encode(['erro' => 'Email e senha obrigatórios']);
            return;
        }

        $usuario = $this->usuarioRepository->findByEmail($data['email']);

        if (!$usuario || !password_verify($data['senha'], $usuario->getSenha())) {
            http_response_code(401);
            echo json_encode(['erro' => 'Credenciais inválidas']);
            return;
        }

        $payload = [
            'sub' => $usuario->getIdUsuario(),
            'email' => $usuario->getEmail(),
            'tipo_usuario' => $usuario->getTipoUsuario(),
            'iat' => time(),
            'exp' => time() + $_ENV['JWT_EXPIRE']
        ];

        $token = JWT::encode($payload, $_ENV['JWT_SECRET'], 'HS256');

        $id_usuario_completo = $this->getUsuarioByTipo($usuario->getIdUsuario(), $usuario->getTipoUsuario());

        http_response_code(200);
        echo json_encode([
            'mensagem' => 'Login realizado com sucesso',
            'token' => $token,
            'usuario' => [
                'id_usuario' => $usuario->getIdUsuario(),
                'tipo_usuario' => $usuario->getTipoUsuario(),
                'id_usuario_completo' => $id_usuario_completo ?? null,
                'nome' => $usuario->getNome(),
                'email' => $usuario->getEmail()
            ]
        ]);
    }

    public function me()
    {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            http_response_code(401);
            echo json_encode(['erro' => 'Token não enviado']);
            return;
        }

        $token = str_replace('Bearer ', '', $headers['Authorization']);

        try {
            $decoded = JWT::decode($token, new Key($_ENV['JWT_SECRET'], 'HS256'));

            echo json_encode([
                'mensagem' => 'Token válido',
                'user' => $decoded
            ]);
        } catch (Exception $e) {
            http_response_code(401);
            echo json_encode([
                'erro' => 'Token inválido ou expirado',
                'detalhe' => $e->getMessage()
            ]);
        }
    }

    public function getUsuarioByTipo(int $id_usuario, string $tipo_usuario)
    {
        switch ($tipo_usuario) {
            case 'ACADEMIA':
                $academia = $this->usuarioRepository->findAcademiaByUsuarioId($id_usuario);
                return $academia ? $academia->getIdAcademia() : null;
            case 'PSICOLOGO':
                $psicologo = $this->usuarioRepository->findPsicologoByUsuarioId($id_usuario);
                return $psicologo ? $psicologo->getIdPsicologo() : null;
            case 'FAMILIA':
                $familia = $this->usuarioRepository->findFamiliaByUsuarioId($id_usuario);
                return $familia ? $familia->getIdFamilia() : null;
            default:
                throw new Exception('Tipo de usuário desconhecido');
        }
    }
}


