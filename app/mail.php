<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dotenv\Dotenv;

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

function renderMailTemplate(string $path, array $data = []): string
{
    if (!file_exists($path)) {
        return '';
    }

    extract($data, EXTR_SKIP);

    ob_start();
    require $path;
    return (string) ob_get_clean();
}

function sendMail(string $to, string $subject, string $html): bool
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $_ENV['MAIL_HOST'] ?? 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['MAIL_USERNAME'] ?? '';
        $mail->Password = $_ENV['MAIL_PASSWORD'] ?? '';
        $mail->SMTPSecure = ($_ENV['MAIL_ENCRYPTION'] ?? 'tls') === 'ssl'
            ? PHPMailer::ENCRYPTION_SMTPS
            : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int) ($_ENV['MAIL_PORT'] ?? 587);

        $mail->setFrom(
            $_ENV['MAIL_FROM_ADDRESS'] ?? 'kabanio.app@gmail.com',
            $_ENV['MAIL_FROM_NAME'] ?? 'Kanbanio'
        );

        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = $subject;
        $mail->Body = $html;
        $mail->AltBody = trim(strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $html)));

        return $mail->send();
    } catch (Exception $e) {
        error_log('Erreur mail : ' . $mail->ErrorInfo);
        return false;
    }
}

function sendAccountCreatedMail(string $email, string $firstName = ''): bool
{
    $html = renderMailTemplate(__DIR__ . '/mails/account_created_mail.php', [
        'email' => $email,
        'firstName' => $firstName,
    ]);

    if ($html === '') {
        return false;
    }

    return sendMail(
        $email,
        'Bienvenue sur Kanbanio',
        $html
    );
}

function sendPasswordChangedMail(string $email): bool
{
    $html = renderMailTemplate(__DIR__ . '/mails/password_changed_mail.php', [
        'email' => $email,
    ]);

    if ($html === '') {
        return false;
    }

    return sendMail(
        $email,
        'Votre mot de passe a été modifié - Kanbanio',
        $html
    );
}

function sendAccountDeletedMail(string $email, string $firstName): bool
{
    $html = renderMailTemplate(__DIR__ . '/mails/account_deleted_mail.php', [
        'email' => $email,
        'firstName' => $firstName,
    ]);

    if ($html === '') {
        return false;
    }

    return sendMail(
        $email,
        'Confirmation de suppression de votre compte - Kanbanio',
        $html
    );
}

function sendResetPasswordMail(string $email, string $resetLink): bool
{
    $html = renderMailTemplate(__DIR__ . '/mails/reset_password_mail.php', [
        'email' => $email,
        'resetLink' => $resetLink
    ]);

    return sendMail(
        $email,
        'Réinitialisation de votre mot de passe - Kanbanio',
        $html
    );
}