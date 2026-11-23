<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Redsys extends BaseConfig
{
    public bool $enabled;
    public string $environment;
    public string $merchantCode;
    public string $terminal;
    public string $secretKey;
    public string $merchantName;
    public string $currency = '978';
    public string $transactionType = '0';
    public string $sandboxUrl = 'https://sis-t.redsys.es:25443/sis/realizarPago';
    public string $productionUrl = 'https://sis.redsys.es/sis/realizarPago';

    public function __construct()
    {
        parent::__construct();

        $this->enabled = filter_var((string) env('redsys.enabled', 'false'), FILTER_VALIDATE_BOOL);
        $this->environment = strtolower((string) env('redsys.environment', 'sandbox'));
        $this->merchantCode = trim((string) env('redsys.merchantCode', ''));
        $this->terminal = trim((string) env('redsys.terminal', '001'));
        $this->secretKey = trim((string) env('redsys.secretKey', ''));
        $this->merchantName = trim((string) env('redsys.merchantName', 'Eventik'));
    }

    public function endpoint(): string
    {
        return $this->environment === 'production' ? $this->productionUrl : $this->sandboxUrl;
    }
}
