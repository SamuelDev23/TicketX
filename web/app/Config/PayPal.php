<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class PayPal extends BaseConfig
{
    public bool $enabled;
    public string $environment;
    public string $clientId;
    public string $clientSecret;
    public string $currency = 'EUR';

    public function __construct()
    {
        parent::__construct();
        $this->enabled = filter_var((string) env('paypal.enabled', 'false'), FILTER_VALIDATE_BOOL);
        $this->environment = strtolower((string) env('paypal.environment', 'sandbox'));
        $this->clientId = trim((string) env('paypal.clientId', ''));
        $this->clientSecret = trim((string) env('paypal.clientSecret', ''));
        $this->currency = strtoupper((string) env('paypal.currency', 'EUR'));
    }

    public function endpoint(): string
    {
        return $this->environment === 'production'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    public function isConfigured(): bool
    {
        return $this->enabled && $this->clientId !== '' && $this->clientSecret !== '';
    }
}
