<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

function sendOrderConfirmationEmail(array $user, string $orderNumber, string $total, string $status): void
{
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = getenv('MAIL_HOST') ?: 'mailpit';
    $mail->Port = (int) (getenv('MAIL_PORT') ?: '1025');
    $mail->SMTPAuth = false;
    $mail->SMTPAutoTLS = false;

    $fromAddress = getenv('MAIL_FROM_ADDRESS') ?: 'no-reply@mini-stack.local';
    $fromName = getenv('MAIL_FROM_NAME') ?: 'Docker PHP MySQL Mini Stack';

    $mail->setFrom($fromAddress, $fromName);
    $mail->addAddress(
        (string) $user['email'],
        trim((string) $user['first_name'] . ' ' . (string) $user['last_name'])
    );

    $mail->isHTML(true);
    $mail->Subject = 'Order confirmation - ' . $orderNumber;

    $htmlBody = sprintf(
        '<h1>Order confirmation</h1>
        <p>Hello %s,</p>
        <p>Your order <strong>%s</strong> has been created.</p>
        <ul>
            <li>Total: %s</li>
            <li>Status: %s</li>
        </ul>
        <p>This email was sent by the Docker PHP MySQL Mini Stack demo project.</p>',
        htmlspecialchars((string) $user['first_name'], ENT_QUOTES, 'UTF-8'),
        htmlspecialchars($orderNumber, ENT_QUOTES, 'UTF-8'),
        htmlspecialchars($total, ENT_QUOTES, 'UTF-8'),
        htmlspecialchars($status, ENT_QUOTES, 'UTF-8')
    );

    $textBody = sprintf(
        "Hello %s,\n\nYour order %s has been created.\nTotal: %s\nStatus: %s\n\nThis email was sent by the Docker PHP MySQL Mini Stack demo project.",
        (string) $user['first_name'],
        $orderNumber,
        $total,
        $status
    );

    $mail->Body = $htmlBody;
    $mail->AltBody = $textBody;

    $mail->send();
}
