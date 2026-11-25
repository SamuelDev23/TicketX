<?php

namespace App\Libraries;

use Config\PayPal;
use Config\Redsys;

/**
 * Punto común para web y futuros controladores API de Android.
 * No contiene lógica de presentación ni sesiones.
 */
final class PaymentService
{
    private RedsysGateway $redsys;
    private PayPalGateway $paypal;

    public function __construct()
    {
        $this->redsys = new RedsysGateway(config(Redsys::class));
        $this->paypal = new PayPalGateway(config(PayPal::class));
    }

    public function isRedsysConfigured(): bool
    {
        return $this->redsys->isConfigured();
    }

    public function isPayPalConfigured(): bool
    {
        return $this->paypal->isConfigured();
    }

    /** @return array{endpoint:string, fields:array<string,string>, order:string} */
    public function createRedsysRedirect(int $amountCents, string $description, string $urlOk, string $urlKo, string $notificationUrl): array
    {
        return $this->redsys->createRedirect($amountCents, $description, $urlOk, $urlKo, $notificationUrl);
    }

    /** @return array<string, mixed>|null */
    public function verifyRedsysResponse(?string $merchantParameters, ?string $signature): ?array
    {
        return $this->redsys->verifyResponse($merchantParameters, $signature);
    }

    /** @return array<string, mixed> */
    public function createPayPalOrder(int $amountCents, string $description, string $customId): array
    {
        return $this->paypal->createOrder($amountCents, $description, $customId);
    }

    /** @return array<string, mixed> */
    public function capturePayPalOrder(string $orderId): array
    {
        return $this->paypal->captureOrder($orderId);
    }

    public function isPayPalCaptureCompleted(array $response): bool
    {
        return strtoupper((string) ($response['status'] ?? '')) === 'COMPLETED';
    }

    /** @param array<string, mixed>|null $response */
    public function isRedsysPaymentApproved(?array $response): bool
    {
        $code = $response['Ds_Response'] ?? $response['DS_RESPONSE'] ?? null;
        return $response !== null && is_numeric($code) && (int) $code >= 0 && (int) $code <= 99;
    }
}
