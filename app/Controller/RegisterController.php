<?php

declare(strict_types=1);

/**
 * RegisterController.php
 * Responsável pelo cadastro do usuário
 * e envio do código de verificação.
 */

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../services/MailService.php';

try {

    /**
     * Apenas POST
     */
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        die('Método não permitido.');
    }

    /**
     * Banco
     */
    $database = new Database();
    $db = $database->connect();

    if (!$db) {
        throw new Exception('Erro ao conectar ao banco.');
    }

    /**
     * Model User
     */
    $userModel = new User($db);

    /**
     * Dados do formulário
     */
    $username        = trim($_POST['username'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $confirmEmail    = trim($_POST['confirm_email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $birthDate       = $_POST['birth_date'] ?? '';

    /**
     * Campos obrigatórios
     */
    if (
        empty($username) ||
        empty($email) ||
        empty($confirmEmail) ||
        empty($password) ||
        empty($confirmPassword) ||
        empty($birthDate)
    ) {
        die('Erro: Todos os campos são obrigatórios.');
    }

    /**
     * Username
     */
    if (!preg_match('/^[a-z0-9._]{3,20}$/', $username)) {
        die(
            'Erro: Username deve conter apenas letras minúsculas, números, ponto ou underline.'
        );
    }

    /**
     * Email
     */
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Erro: E-mail inválido.');
    }

    if ($email !== $confirmEmail) {
        die('Erro: Os e-mails não coincidem.');
    }

    /**
     * Senha
     */
    if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{5,}$/', $password)) {
        die(
            'Erro: A senha precisa ter pelo menos 5 caracteres, 1 letra maiúscula e 1 número.'
        );
    }

    if ($password !== $confirmPassword) {
        die('Erro: As senhas não coincidem.');
    }

    /**
     * Verificar username
     */
    $stmt = $db->prepare("
        SELECT id
        FROM users
        WHERE username = :username
        LIMIT 1
    ");

    $stmt->bindParam(':username', $username);
    $stmt->execute();

    if ($stmt->fetch()) {
        die('Erro: Username já existe.');
    }

    /**
     * Verificar email
     */
    $stmt = $db->prepare("
        SELECT id
        FROM users
        WHERE email = :email
        LIMIT 1
    ");

    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->fetch()) {
        die('Erro: E-mail já cadastrado.');
    }

    /**
     * Gerar código de verificação
     */
    $verificationCode = (string) rand(100000, 999999);

    /**
     * E-mail não verificado
     */
    $emailVerified = 0;

    /**
     * Cadastro do usuário
     */
    $result = $userModel->createUser(
        $username,
        $email,
        $password,
        $birthDate,
        $verificationCode,
        $emailVerified
    );

    /**
     * Resultado cadastro
     */
    if ($result) {

        /**
         * Instanciar MailService
         */
        $mailService = new MailService();

        /**
         * Enviar código
         */
        $mailSent = $mailService->sendVerificationCode(
            $email,
            $verificationCode
        );

        /**
         * Email enviado
         */
        if ($mailSent) {

            header(
                'Location: /daviweb/verify-code.php?email=' .
                urlencode($email)
            );

            exit();
        }

        /**
         * Falha no envio
         */
        echo 'Usuário cadastrado, mas o e-mail não foi enviado.';
        exit();
    }

    /**
     * Falha cadastro
     */
    echo 'Erro: Não foi possível cadastrar o usuário.';

} catch (Exception $e) {

    echo 'Erro do sistema: ' . $e->getMessage();
}