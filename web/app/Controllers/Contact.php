<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Contact extends BaseController
{
    public function index(): string|ResponseInterface
    {
        return view('contact/index', [
            'categories' => [
                'conciertos' => ['label' => 'Conciertos', 'icon' => 'music_note'],
                'festivales' => ['label' => 'Festivales', 'icon' => 'festival'],
                'teatro' => ['label' => 'Teatro', 'icon' => 'theater_comedy'],
                'deportes' => ['label' => 'Deportes', 'icon' => 'sports_soccer'],
                'comedia' => ['label' => 'Comedia', 'icon' => 'mic'],
            ],
            'contactSuccess' => session()->getFlashdata('contactSuccess'),
            'contactError' => session()->getFlashdata('contactError'),
            'validation' => null,
        ]);
    }

    public function submit(): string|ResponseInterface
    {
        $rules = [
            'name' => 'required|max_length[150]',
            'email' => 'required|valid_email|max_length[254]',
            'subject' => 'required|max_length[150]',
            'message' => 'required|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return $this->renderForm($this->validator->getErrors());
        }

        $emailConfig = config(\Config\Email::class);
        $recipient = trim((string) env('email.contactRecipient', env('email.purchaseRecipient', '')));
        $fromEmail = trim((string) $emailConfig->fromEmail);

        if ($recipient === '' || $fromEmail === '') {
            log_message('error', 'Contacto: falta configurar el destinatario o remitente del correo.');
            return $this->renderForm([], 'No se pudo enviar el mensaje. Inténtalo de nuevo más tarde.');
        }

        $senderName = trim((string) $this->request->getPost('name'));
        $senderEmail = strtolower(trim((string) $this->request->getPost('email')));
        $subject = trim((string) $this->request->getPost('subject'));
        $message = trim((string) $this->request->getPost('message'));
        $email = service('email');
        $email->setFrom($fromEmail, $emailConfig->fromName ?: 'Eventik');
        $email->setTo($recipient);
        $email->setReplyTo($senderEmail, $senderName);
        $email->setSubject('Contacto web · ' . $subject);
        $email->setMailType('html');
        $email->setMessage(view('emails/contact', [
            'senderName' => $senderName,
            'senderEmail' => $senderEmail,
            'subject' => $subject,
            'message' => $message,
        ]));

        if (! $email->send()) {
            log_message('error', 'Contacto: no se pudo enviar el mensaje. {debug}', [
                'debug' => $email->printDebugger(['headers']),
            ]);
            return $this->renderForm([], 'No se pudo enviar el mensaje. Inténtalo de nuevo más tarde.');
        }

        return redirect()->route('contact')->with('contactSuccess', true);
    }

    private function renderForm(array $errors = [], ?string $contactError = null): string
    {
        return view('contact/index', [
            'categories' => [
                'conciertos' => ['label' => 'Conciertos', 'icon' => 'music_note'],
                'festivales' => ['label' => 'Festivales', 'icon' => 'festival'],
                'teatro' => ['label' => 'Teatro', 'icon' => 'theater_comedy'],
                'deportes' => ['label' => 'Deportes', 'icon' => 'sports_soccer'],
                'comedia' => ['label' => 'Comedia', 'icon' => 'mic'],
            ],
            'contactSuccess' => false,
            'contactError' => $contactError,
            'validation' => $this->validator,
            'contactErrors' => $errors,
        ]);
    }
}
