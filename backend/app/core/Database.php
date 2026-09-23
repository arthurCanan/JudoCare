<?php

namespace App\core;

use PDO;
use PDOException;

class Database
{

    private static $instance = null;
    private $connection;

    private function __construct()
    {
        $dbConfig = require __DIR__ . '/../../config/database.php';

        $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['dbname']};charset={$dbConfig['charset']}";
        // $dsn = "mysql:host=localhost;dbname=JudoCare;charset=utf8mb4";

        try {
            $this->connection = new PDO($dsn, $dbConfig['user'], $dbConfig['pass']);
            // $this->connection = new PDO($dsn, "root", "acl654970");
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erro de conexão com Banco de Dados: " . $e->getMessage());
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->connection;
    }
}
