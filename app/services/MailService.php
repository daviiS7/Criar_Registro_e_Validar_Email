<?php

declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

class MailService
{
    /**
     * Instância do PHPMailer
     */
    private PHPMailer $mailer;

    /**
     * Construtor
     */
    public function __construct(
        string $username = 'dwdeconomy@gmail.com',
        string $password = 'uwoy fezr sztp nvkd'
    )
    {
        $this->mailer = new PHPMailer(true);

        try {

            $this->mailer->isSMTP();

            $this->mailer->Host = 'smtp.gmail.com';

            $this->mailer->SMTPAuth = true;

            $this->mailer->Username = $username;

            $this->mailer->Password = $password;

            $this->mailer->SMTPSecure =
                PHPMailer::ENCRYPTION_STARTTLS;

            $this->mailer->Port = 587;

            $this->mailer->CharSet = 'UTF-8';

            $this->mailer->setFrom(
                $this->mailer->Username,
                'DaviWeb'
            );

        } catch (Exception $e) {

            throw new Exception(
                'Erro ao configurar MailService: ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Enviar código
     */
    public function sendVerificationCode(
        string $email,
        string $code
    ): bool {

        try {

            $this->mailer->clearAddresses();

            $this->mailer->addAddress($email);

            $this->mailer->isHTML(true);

            $this->mailer->Subject =
                'Código de Verificação';

            $this->mailer->Body =
                "
                    <h2>Código de Verificação</h2>

                    <p>
                        Seu código de verificação é:
                    </p>

                    <h1>{$code}</h1>
                ";

            $this->mailer->AltBody =
                "Seu código de verificação é: {$code}";

            return $this->mailer->send();

        } catch (Exception $e) {

            throw new Exception(
                'Erro PHPMailer: ' .
                $this->mailer->ErrorInfo
            );
        }
    }
}