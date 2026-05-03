<?php


class Connection{

    private $host = 'localhost';
    private $dbname = 'db_usivent';
    private $username = 'root';
    private $password = '';

    public function connect(): \PDO {

        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $pdo = new PDO($dsn, $this->username, $this->password, $options);
            // Conexión establecida (no imprimir para evitar interferir con respuestas HTTP)
            return $pdo;

        } catch (\Throwable $th) {
            echo " Error en la conexión: " . $th->getMessage();
            exit;
        }
    }
}


// Se eliminó el ejemplo comentado con MySQLi para evitar confusiones con PDO.
?>


