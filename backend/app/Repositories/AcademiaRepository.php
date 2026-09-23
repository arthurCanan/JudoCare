<?php

namespace App\Repositories;

use App\models\Academia;
use PDO;

class AcademiaRepository{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(Academia $academia){
        $sql = "INSERT INTO academia( 
                    id_usuario,
                    nome_fantasia,
                    endereco,
                    cidade,
                    telefone
                ) VALUES (
                    :id_usuario,
                    :nome_fantasia,
                    :endereco,
                    :cidade,
                    :telefone
                );";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_usuario' => $academia->getIdUsuario(),
            ':nome_fantasia' => $academia->getNomeFantasia(),
            ':endereco' => $academia->getEndereco(),
            ':cidade' => $academia->getCidade(),
            ':telefone' => $academia->getTelefone()
        ]);

        return $this->pdo->lastInsertId();
    }

    public function findByIdUsuario(int $id_usuario){
        $sql = "SELECT * FROM academia
                    WHERE id_usuario = :id_usuario LIMIT 1;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_usuario' => $id_usuario]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$data){
            return null;
        }

        return new Academia(
            $id_usuario,
            $data['nome_fantasia'],
            $data['id_academia'],
            $data['endereco'],
            $data['cidade'],
            $data['telefone'],
        );
    }

    public function findByIdAcademia(int $id_academia){
        $sql = "SELECT * FROM academia
                    WHERE id_academia = :id_academia LIMIT 1;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_academia' => $id_academia]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$data){
            return null;
        }

        return new Academia(
            $data['id_usuario'],
            $data['nome_fantasia'],
            $data['id_academia']?? null,
            $data['endereco']?? null,
            $data['cidade']?? null,
            $data['telefone']?? null,
        );
    }

    

     public function findAll(){

        $sql = "SELECT * FROM academia
                ORDER BY nome_fantasia ASC;";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if(!$data){
            return [];
        }

        return $data;
    }

    public function update(Academia $academia){

        $sql = "UPDATE academia
                    SET
                        nome_fantasia = :nome_fantasia,
                        endereco = :endereco,
                        cidade = :cidade,
                        telefone = :telefone
                WHERE id_academia = :id_academia;";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome_fantasia' => $academia->getNomeFantasia(),
            ':endereco' => $academia->getEndereco(),
            ':cidade' => $academia->getCidade(),
            ':telefone' => $academia->getTelefone(),
            ':id_academia' => $academia->getIdAcademia()
        ]);
    }

    public function delete(int $id_academia){

        $sql = "DELETE FROM academia
                WHERE id_academia = :id_academia;";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id_academia' => $id_academia
        ]);
    }

    public function count(){

        $sql = "SELECT COUNT(*) as total
                FROM academia;";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute();

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int) $data['total'];
    }

}