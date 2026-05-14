<?php

class Database
{
    private string $host = 'localhost';
    private string $dbname = 'daviweb';
    private string $username = 'root';
    private string $password = '';

    public function connect(): ?PDO
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";

            $connection = new PDO($dsn, $this->username, $this->password);

            $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $connection->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

            return $connection;

        } catch (PDOException $e) {

            die('Erro na conexão com o banco de dados: ' . $e->getMessage());
        }
    }
}
?>