<?php
namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

class EmailService {
    // Configurações do servidor SMTP (Idealmente viriam de um arquivo .env ou config.php)
    private $host = 'smtp.mailtrap.io'; // Exemplo: smtp.gmail.com
    private $port = 2525;                // 587 para Gmail (TLS)
    private $username = 'seu_usuario';
    private $password = 'sua_senha';
    private $fromEmail = 'sistema@recrutamento.com';
    private $fromName = 'Recrutamento Online';

    public function send($to, $subject, $body) {
        $mail = new PHPMailer(true);

        try {
            // Configurações do Servidor
            $mail->isSMTP();
            $mail->Host       = $this->host;
            $mail->SMTPAuth   = true;
            $mail->Username   = $this->username;
            $mail->Password   = $this->password;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Ou ENCRYPTION_SMTPS
            $mail->Port       = $this->port;
            $mail->CharSet    = 'UTF-8';

            // Destinatários
            $mail->setFrom($this->fromEmail, $this->fromName);
            $mail->addAddress($to);

            // Conteúdo do E-mail
            $mail->isHTML(true);
            $mail->Subject = $subject;
            
            // Template HTML
            $mail->Body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; border: 1px solid #ddd; padding: 20px;'>
                <h2 style='color: #007bff; text-align: center;'>{$this->fromName}</h2>
                <div style='font-size: 16px; color: #333;'>
                    {$body}
                </div>
                <p style='margin-top: 30px; font-size: 12px; color: #777; border-top: 1px solid #eee; padding-top: 10px;'>
                    Este é um e-mail automático enviado pelo sistema.
                </p>
            </div>";

            // Texto alternativo para clientes de e-mail que não aceitam HTML
            $mail->AltBody = strip_tags($body);

            return $mail->send();
        } catch (Exception $e) {
            error_log("Erro PHPMailer: {$mail->ErrorInfo}");
            return false;
        }
    }
}