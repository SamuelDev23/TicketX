<?php

namespace App\Libraries;

use Config\Email;
use chillerlan\QRCode\{QRCode, QROptions};
use chillerlan\QRCode\Output\QRGdImagePNG;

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
        $message = view('emails/purchase', compact('event', 'selection', 'response', 'order', 'recipient'));
        $imageName = basename((string) $event['image']);
        $imagePath = str_contains((string) $event['image'], 'uploads/')
            ? FCPATH . 'uploads/events/' . basename(dirname((string) $event['image'])) . '/' . $imageName
            : FCPATH . 'assets/images/' . $imageName;
        if (is_file($imagePath)) {
            $imageBinary = file_get_contents($imagePath);
            if ($imageBinary !== false) {
                $imageMime = mime_content_type($imagePath) ?: 'image/jpeg';
                $email->attach($imageBinary, 'inline', 'event-image-' . $imageName, $imageMime);
                $imageCid = $email->setAttachmentCID('event-image-' . $imageName);
                $imageUrl = asset_url('assets/images/' . $event['image']);
                $message = str_replace('src="' . esc($imageUrl, 'attr') . '"', 'src="cid:' . $imageCid . '"', $message);
            }
        }
        if (class_exists(QRCode::class)) {
            $qrOptions = new QROptions(['outputInterface' => QRGdImagePNG::class, 'outputBase64' => false, 'scale' => 8]);
            $qrBinary = (new QRCode($qrOptions))->render($order);
            $email->attach($qrBinary, 'inline', 'purchase-qr.png', 'image/png');
            $cid = $email->setAttachmentCID('purchase-qr.png');
            $qrData = 'cid:' . $cid;
            $qrSection = '<section style="margin-top:22px;padding:22px;text-align:center;border:1px solid #d9cafd;border-radius:20px;background:#fff"><h2 style="margin:0 0 10px;color:#11113d;font-size:22px">Código QR de la compra</h2><p style="margin:0 0 14px;color:#514b85">Presenta este código como referencia de tu compra.</p><img src="' . $qrData . '" alt="Código QR de la compra" style="display:block;width:190px;height:190px;margin:0 auto"></section>';
            $anchor = '<p style="text-align:center;margin:28px 0 10px"><a href=';
            $message = str_replace($anchor, $qrSection . $anchor, $message);
        }
        $email->setMessage($message);
        if (! $email->send()) {
            log_message('error', 'No se pudo enviar el correo de confirmación de compra. {debug}', ['debug' => $email->printDebugger(['headers'])]);
            return false;
        }
        return true;
    }
}
