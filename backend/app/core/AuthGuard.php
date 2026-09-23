<?php

namespace App\core;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class AuthGuard
{
    public static function check()
    {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            http_response_code(401);
            echo json_encode(['erro' => 'Token não informado']);
            exit;
        }

        $authHeader = $headers['Authorization'];
        $token = trim(str_replace('Bearer ', '', $authHeader));

        try {
            $decoded =  JWT::decode(
                $token,
                new key($_ENV['JWT_SECRET'], 'HS256')
            );
            return $decoded;
        } catch (\Exception $e) {
            http_response_code(401);
            echo json_encode(['erro' => 'Token Inválido ou expirado']);
            exit;
        }
    }

    public static function allow($tipo)
    {
        $user = self::check();

        if ($user->tipo_usuario !== $tipo) {
            http_response_code(403);
            echo json_encode(['erro' => 'Acesso não permitido']);
            exit;
        }

        return $user;
    }

    public static function allowAny($tipo){
        $user = self::check();

        if (!\in_array($user->tipo_usuario, $tipo)) {
            http_response_code(403);
            echo json_encode(['erro' => 'Acesso não permitido']);
            exit;
        }

        return $user;
    }
}
