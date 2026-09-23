<?php

namespace App\Repositories;

use PDO;
use App\models\Professor;

class ProfessorRepository{
    private PDO $pdo;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function create(Professor $professor){
        $sql = "INSERT INTO professor(
                id_academia, nome, graduacao, especializacao
            ) VALUES(
                :id_academia,
                :nome,
                :graduacao,
                :especializacao
            );";
        
        $stmt =$this->pdo->prepare($sql);
        $stmt->execute([
            ':id_academia' => $professor->getIdAcademia(),
            ':nome' => $professor->getNome(),
            ':graduacao' => $professor->getGraduacao(),
            ':especializacao' => $professor->getEspecializacao()
        ]);

        return $stmt->rowCount();
    }

    public function update(Professor $professor){
        $sql = 'UPDATE professor SET
                    nome = :nome,
                    graduacao = :graduacao,
                    especializacao = :especializacao
                WHERE id_professor = :id_professor
                    AND id_academia = :id_academia';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $professor->getNome(),
            ':graduacao' => $professor->getGraduacao(),
            ':especializacao' => $professor->getEspecializacao(),
            ':id_professor' => $professor->getIdProfessor(),
            ':id_academia' => $professor->getIdAcademia()
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(Professor $professor){
        $sql = "DELETE FROM professor
                    WHERE id_professor = :id_professor
                        AND id_academia = :id_academia;";   
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_academia' => $professor->getIdAcademia(),
            ':id_professor' => $professor->getIdProfessor()
        ]);

        return $stmt->rowCount() > 0;
    }

    public function findByIdProfessor($id_professor){
        $sql = "SELECT * FROM professor 
                    WHERE id_professor = :id_professor LIMIT 1;";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_professor' => $id_professor]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$data){
            return null;
        }

        return new Professor(
            $data['id_academia'],
            $data['nome'],
            $data['graduacao'],
            $data['especializacao'],
            $data['id_professor'],
        );
    }

    public function findAllByIdAcademia(int $id_academia){
        $sql = "SELECT 
                    id_professor,
                    nome,
                    graduacao,
                    especializacao
                FROM professor
                    WHERE id_academia = :id_academia;";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_academia' => $id_academia]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByIdAndAcademia(int $id_professor, int $id_academia){
        $sql = "SELECT * FROM professor
                    WHERE id_academia = :id_academia
                        AND id_professor = :id_professor LIMIT 1;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_academia' => $id_academia,
            ':id_professor' => $id_professor
        ]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$data){
            return null;
        }

        return new Professor(
            $data['id_academia'],
            $data['nome'],
            $data['graduacao'],
            $data['especializacao'],
            $id_professor
        );
    }
}