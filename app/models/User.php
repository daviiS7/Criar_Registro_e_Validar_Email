<?php

declare(strict_types=1);

/**
 * Classe User
 * Responsável pelas operações da tabela users.
 */

class User
{
    /**
     * Conexão PDO
     */
    private PDO $conn;

    /**
     * Construtor
     */
    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    /**
     * Cadastra um novo usuário
     */
    public function createUser(
        string $username,
        string $email,
        string $password,
        string $birth_date,
        string $verificationCode,
        int $emailVerified
    ): bool {

        try {

            $sql = "
                INSERT INTO users
                (
                    username,
                    email,
                    password,
                    birth_date,
                    verification_code,
                    email_verified
                )
                VALUES
                (
                    :username,
                    :email,
                    :password,
                    :birth_date,
                    :verification_code,
                    :email_verified
                )
            ";

            $stmt = $this->conn->prepare($sql);

            /**
             * Bind dos parâmetros
             */
            $stmt->bindParam(
                ':username',
                $username
            );

            $stmt->bindParam(
                ':email',
                $email
            );

            $stmt->bindParam(
                ':password',
                $password
            );

            $stmt->bindParam(
                ':birth_date',
                $birth_date
            );

            $stmt->bindParam(
                ':verification_code',
                $verificationCode
            );

            $stmt->bindParam(
                ':email_verified',
                $emailVerified,
                PDO::PARAM_INT
            );

            return $stmt->execute();

        } catch (PDOException $e) {

            return false;
        }
    }
}