<?php

namespace App\Libraries;

use Config\Email;

final class PurchaseMailer
{
    /** @param array<string, mixed> $event @param array<string, mixed> $selection @param array<string, mixed> $response */
    public function send(array $event, array $selection, array $response): bool
    {
        $emailConfig = config(Email::class);
        $recipient = trim((string) env('email.purchaseRecipient', ''));
        if ($recipient === '' || $emailConfig->fromEmail === '' || $emailConfig->SMTPHost === '') {
            log_message('warning', 'Email de compra omitido: SMTP o destinatario de pruebas sin configurar.');
            return false;
        }
        $order = (string) ($response['Ds_Order'] ?? $response['DS_ORDER'] ?? 'sin número');
        $email = service('email');
        $email->setFrom($emailConfig->fromEmail, $emailConfig->fromName ?: 'Eventik');
        $email->setTo($recipient);
        $email->setSubject('Compra confirmada · ' . $event['title']);
        $email->setMailType('html');
        $email->setMessage(view('emails/purchase', compact('event', 'selection', 'response', 'order', 'recipient')));
        if (! $email->send()) {
            log_message('error', 'No se pudo enviar el correo de confirmación de compra. {debug}', ['debug' => $email->printDebugger(['headers'])]);
            return false;
        }
        return true;
    }
}
