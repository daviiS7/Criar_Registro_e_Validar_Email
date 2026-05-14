<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1400">
    <title>Cadastro - DaviWeb</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            background: #e9edf2;

            min-height: 100vh;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 40px;
        }

        .container {
            width: 1100px;
            background: white;

            border-radius: 20px;
            overflow: hidden;

            display: flex;

            box-shadow:
                0 15px 45px rgba(0, 0, 0, 0.12);
        }

        /* ESQUERDA */

        .left {
            width: 42%;

            background:
                linear-gradient(135deg, #0f172a, #1e293b);

            color: white;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            padding: 60px 40px;

            text-align: center;
        }

        .left img {
            width: 150px;
            margin-bottom: 35px;
        }

        .left h1 {
            font-size: 58px;
            margin-bottom: 20px;
        }

        .left p {
            font-size: 19px;
            line-height: 1.8;
            color: #cbd5e1;
        }

        /* DIREITA */

        .right {
            width: 58%;
            padding: 55px 60px;
        }

        .right h2 {
            font-size: 25px;
            color: #0f172a;

            margin-bottom: 40px;
        }

        .input-group {
            margin-bottom: 24px;
        }

        .input-group label {
            display: block;

            margin-bottom: 10px;

            font-size: 16px;
            font-weight: 600;

            color: #334155;
        }

        .input-group input {
            width: 100%;
            height: 58px;

            padding: 0 18px;

            border: 1px solid #cbd5e1;
            border-radius: 12px;

            background: #f8fafc;

            font-size: 16px;

            transition: 0.2s;
        }

        .input-group input:focus {
            outline: none;

            border-color: #2563eb;

            background: white;

            box-shadow:
                0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .btn {
            width: 100%;
            height: 60px;

            margin-top: 10px;

            border: none;
            border-radius: 12px;

            background: #2563eb;

            color: white;

            font-size: 18px;
            font-weight: bold;

            cursor: pointer;

            transition: 0.2s;
        }

        .btn:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- ESQUERDA -->

        <div class="left">

            <img src="../assests/DwD_sem_fundo.png" alt="Logo">

            <h1>DwD Soluções XP</h1>

            <p>
                Plataforma moderna para gerenciamento,
                cadastro e acesso aos sistemas da DaviWeb.
            </p>

        </div>

        <!-- DIREITA -->

        <div class="right">

            <h2>Criar Conta</h2>

            <form action="index.php" method="POST">

                <div class="input-group">
                    <label>Nome de Usuário</label>

                    <input
                        type="text"
                        name="username"
                        placeholder="Digite seu username"
                        required>
                </div>

                <div class="input-group">
                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Digite seu email"
                        required>
                </div>

                <div class="input-group">
                    <label>Confirmar Email</label>

                    <input
                        type="email"
                        name="confirm_email"
                        placeholder="Repita seu email"
                        required>
                </div>

                <div class="input-group">
                    <label>Senha</label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Digite sua senha"
                        required>
                </div>

                <div class="input-group">
                    <label>Confirmar Senha</label>

                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Repita sua senha"
                        required>
                </div>

                <div class="input-group">
                    <label>Data de Nascimento</label>

                    <input
                        type="date"
                        name="birth_date"
                        required>
                </div>

                <button type="submit" class="btn">
                    Criar Conta
                </button>

            </form>

        </div>

    </div>

</body>

</html>