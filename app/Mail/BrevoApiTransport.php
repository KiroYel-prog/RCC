<?php

namespace App\Mail;

use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\MessageConverter;

class BrevoApiTransport extends AbstractTransport
{
    public function __construct(private string $apiKey) {}

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());

        $to = [];
        foreach ($email->getTo() as $addr) {
            $to[] = ['email' => $addr->getAddress(), 'name' => $addr->getName() ?? ''];
        }

        $payload = [
            'sender'      => [
                'email' => $email->getFrom()[0]->getAddress(),
                'name'  => $email->getFrom()[0]->getName() ?? 'Philippine Red Cross',
            ],
            'to'          => $to,
            'subject'     => $email->getSubject(),
            'htmlContent' => $email->getHtmlBody() ?? nl2br(htmlspecialchars($email->getTextBody() ?? '')),
        ];

        $ch = curl_init('https://api.brevo.com/v3/smtp/email');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => [
                'accept: application/json',
                'api-key: ' . $this->apiKey,
                'content-type: application/json',
            ],
            CURLOPT_TIMEOUT        => 15,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 400) {
            throw new \Exception('Brevo API error ' . $httpCode . ': ' . $response);
        }
    }

    public function __toString(): string
    {
        return 'brevo+api://api.brevo.com';
    }
}
