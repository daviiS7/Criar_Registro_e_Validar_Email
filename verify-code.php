<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

// Inicia a saída HTML
echo '<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação de Código</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h1 {
            color: #007bff;
            margin-bottom: 20px;
            font-size: 1.8em;
        }
        p {
            margin-bottom: 15px;
            line-height: 1.6;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"] {
            width: calc(100% - 20px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1em;
            box-sizing: border-box;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1.1em;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #218838;
        }
        .success {
            color: #28a745;
            font-weight: bold;
            background-color: #e6ffed;
            padding: 10px;
            border-radius: 4px;
            margin-top: 20px;
        }
        .error {
            color: #dc3545;
            font-weight: bold;
            background-color: #ffe6e6;
            padding: 10px;
            border-radius: 4px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">';

try {
    $database = new Database();
    $db = $database->connect();

    if (!$db) {
        throw new Exception("Erro ao conectar ao banco de dados.");
    }

    // Pega e sanitiza o e-mail da URL
    $email = $_GET['email'] ?? '';
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    if (empty($email)) {
        echo '<p class="error">E-mail não fornecido na URL.</p>';
        echo '</div></body></html>';
        exit();
    }

    // Verifica se o formulário foi submetido
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $submittedEmail = $_POST['email'] ?? '';
        $verificationCode = $_POST['verification_code'] ?? '';

        // Validação básica dos dados submetidos
        if (empty($submittedEmail) || empty($verificationCode)) {
            echo '<p class="error">Por favor, preencha o código de verificação.</p>';
        } elseif ($submittedEmail !== $email) {
            echo '<p class="error">E-mail de verificação inconsistente.</p>';
        } else {
            // 3. Verificar no banco: email e verification_code
            $stmt = $db->prepare("SELECT id FROM users WHERE email = :email AND verification_code = :code AND email_verified = 0 LIMIT 1");
            $stmt->bindParam(':email', $submittedEmail);
            $stmt->bindParam(':code', $verificationCode);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Se correto: atualizar email_verified = 1 e remover verification_code
                $updateStmt = $db->prepare("UPDATE users SET email_verified = 1, verification_code = NULL WHERE id = :id");
                $updateStmt->bindParam(':id', $user['id'], PDO::PARAM_INT);
                $updateStmt->execute();
                echo '<h1>Verificação Concluída</h1>';
                echo '<p class="success">Conta verificada com sucesso!</p>';
                echo '<p>Você já pode fazer login.</p>';
            } else {
                // Se errado: mostrar "Código inválido"
                echo '<h1>Verificação de Código</h1>';
                echo '<p class="error">Código inválido ou e-mail já verificado.</p>';
                // Re-exibe o formulário para nova tentativa
                displayVerificationForm($email);
            }
        }
    } else {
        // Requisição GET inicial
        echo '<h1>Verificação de Código</h1>';
        echo '<p>Enviamos um código de verificação para o e-mail: <strong>' . htmlspecialchars($email) . '</strong></p>';
        echo '<p>Por favor, insira o código abaixo para verificar sua conta.</p>';
        displayVerificationForm($email);
    }

} catch (PDOException $e) {
    echo '<p class="error">Erro do Banco de Dados: ' . $e->getMessage() . '</p>';
} catch (Exception $e) {
    echo '<p class="error">Erro do Sistema: ' . $e->getMessage() . '</p>';
}

echo '</div></body></html>';

/**
 * Função auxiliar para exibir o formulário de verificação
 */
function displayVerificationForm(string $email): void {
    echo '
        <form action="" method="POST">
            <div class="form-group">
                <label for="verification_code">Código de Verificação:</label>
                <input type="text" id="verification_code" name="verification_code" required maxlength="6" pattern="[0-9]{6}" title="O código deve ter 6 dígitos numéricos">
            </div>
            <input type="hidden" name="email" value="' . htmlspecialchars($email) . '">
            <button type="submit">Verificar</button>
        </form>';
}

?>
