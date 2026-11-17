<?php

namespace App\Libraries;

use Config\Redsys;
use RuntimeException;

final class RedsysGateway
{
    public const SIGNATURE_VERSION = 'HMAC_SHA512_V2';

    public function __construct(private readonly Redsys $config)
    {
    }

    public function isConfigured(): bool
    {
        return $this->config->enabled
            && preg_match('/^\d{9}$/', $this->config->merchantCode) === 1
            && preg_match('/^\d{1,3}$/', $this->config->terminal) === 1
            && $this->config->secretKey !== '';
    }

    /**
     * @return array{endpoint:string, fields:array<string,string>, order:string}
     */
    public function createRedirect(int $amountCents, string $description, string $urlOk, string $urlKo, string $notificationUrl): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Redsys todavía no está configurado.');
        }

        if ($amountCents < 1) {
            throw new RuntimeException('El importe de la operación no es válido.');
        }

        $order = $this->createOrderNumber();
        $parameters = [
            'DS_MERCHANT_AMOUNT' => (string) $amountCents,
            'DS_MERCHANT_ORDER' => $order,
            'DS_MERCHANT_MERCHANTCODE' => $this->config->merchantCode,
            'DS_MERCHANT_CURRENCY' => $this->config->currency,
            'DS_MERCHANT_TRANSACTIONTYPE' => $this->config->transactionType,
            'DS_MERCHANT_TERMINAL' => str_pad($this->config->terminal, 3, '0', STR_PAD_LEFT),
            'DS_MERCHANT_MERCHANTNAME' => mb_substr($this->config->merchantName, 0, 25),
            'DS_MERCHANT_PRODUCTDESCRIPTION' => mb_substr($description, 0, 125),
            'DS_MERCHANT_MERCHANTURL' => $notificationUrl,
            'DS_MERCHANT_URLOK' => $urlOk,
            'DS_MERCHANT_URLKO' => $urlKo,
            'DS_MERCHANT_CONSUMERLANGUAGE' => '001',
        ];

        $merchantParameters = self::base64UrlEncode(json_encode($parameters, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));

        return [
            'endpoint' => $this->config->endpoint(),
            'order' => $order,
            'fields' => [
                'Ds_SignatureVersion' => self::SIGNATURE_VERSION,
                'Ds_MerchantParameters' => $merchantParameters,
                'Ds_Signature' => $this->sign($merchantParameters, $order),
            ],
        ];
    }

    /** @return array<string, mixed>|null */
    public function verifyResponse(?string $merchantParameters, ?string $signature): ?array
    {
        if (! $this->isConfigured() || ! is_string($merchantParameters) || $merchantParameters === '' || ! is_string($signature) || $signature === '') {
            return null;
        }

        $decoded = json_decode(self::base64UrlDecode($merchantParameters), true);
        if (! is_array($decoded)) {
            return null;
        }

        $order = (string) ($decoded['Ds_Order'] ?? $decoded['DS_ORDER'] ?? '');
        if ($order === '' || ! hash_equals($this->sign($merchantParameters, $order), rtrim($signature, '='))) {
            return null;
        }

        return $decoded;
    }

    private function sign(string $merchantParameters, string $order): string
    {
        $key = str_pad(substr($this->config->secretKey, 0, 16), 16, '0');
        $operationKey = openssl_encrypt($order, 'aes-128-cbc', $key, OPENSSL_RAW_DATA, str_repeat("\0", 16));
        if ($operationKey === false) {
            throw new RuntimeException('No se pudo generar la firma de Redsys.');
        }

        $signature = hash_hmac('sha512', $merchantParameters, base64_encode($operationKey), true);

        return self::base64UrlEncode($signature);
    }

    private function createOrderNumber(): string
    {
        return substr((string) time(), -10) . str_pad((string) random_int(0, 99), 2, '0', STR_PAD_LEFT);
    }

    private static function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $value): string
    {
        $value = strtr($value, '-_', '+/');
        $value .= str_repeat('=', (4 - strlen($value) % 4) % 4);
        $decoded = base64_decode($value, true);

        return $decoded === false ? '' : $decoded;
    }
}
