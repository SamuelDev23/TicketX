<?php

namespace App\Libraries;

use Config\PayPal;
use RuntimeException;

final class PayPalGateway
{
    public function __construct(private readonly PayPal $config)
    {
    }

    public function isConfigured(): bool
    {
        return $this->config->isConfigured();
    }

    public function createOrder(int $amountCents, string $description, string $customId): array
    {
        $amount = number_format($amountCents / 100, 2, '.', '');
        return $this->request('POST', '/v2/checkout/orders', [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'custom_id' => $customId,
                'description' => $description,
                'amount' => ['currency_code' => $this->config->currency, 'value' => $amount],
            ]],
        ]);
    }

    public function captureOrder(string $orderId): array
    {
        return $this->requestRaw('POST', '/v2/checkout/orders/' . rawurlencode($orderId) . '/capture', '{}', [
            'Authorization: Bearer ' . $this->accessToken(),
            'Content-Type: application/json',
            'Prefer: return=representation',
        ]);
    }

    private function accessToken(): string
    {
        $response = $this->requestRaw('POST', '/v1/oauth2/token', 'grant_type=client_credentials', [
            'Authorization: Basic ' . base64_encode($this->config->clientId . ':' . $this->config->clientSecret),
            'Content-Type: application/x-www-form-urlencoded',
        ]);
        if (! isset($response['access_token'])) {
            throw new RuntimeException('PayPal no devolvió un token de acceso.');
        }
        return (string) $response['access_token'];
    }

    private function request(string $method, string $path, array $payload): array
    {
        $token = $this->accessToken();
        return $this->requestRaw($method, $path, json_encode($payload, JSON_THROW_ON_ERROR), [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json',
            'Prefer: return=representation',
        ]);
    }

    private function requestRaw(string $method, string $path, string $body, array $headers): array
    {
        $handle = curl_init($this->config->endpoint() . $path);
        curl_setopt_array($handle, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
        ]);
        $raw = curl_exec($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        $error = curl_error($handle);
        curl_close($handle);
        if ($raw === false || $error !== '') {
            throw new RuntimeException('No se pudo conectar con PayPal: ' . $error);
        }
        $decoded = json_decode((string) $raw, true);
        if (! is_array($decoded)) {
            throw new RuntimeException('Respuesta inválida de PayPal.');
        }
        if ($status < 200 || $status >= 300) {
            log_message('error', 'PayPal API error {status}: {details}', ['status' => $status, 'details' => json_encode($decoded)]);
            throw new RuntimeException((string) ($decoded['message'] ?? 'PayPal rechazó la operación.'));
        }
        return $decoded;
    }
}
