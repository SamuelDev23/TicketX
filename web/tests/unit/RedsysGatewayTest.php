<?php

namespace Tests\Unit;

use App\Libraries\RedsysGateway;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Redsys;
use ReflectionMethod;

final class RedsysGatewayTest extends CIUnitTestCase
{
    public function testSignatureMatchesOfficialHmacSha512Vector(): void
    {
        $config = new Redsys();
        $config->secretKey = 'sq7HjrUOBfKmC576ILgskD5srU870gJ7';
        $gateway = new RedsysGateway($config);
        $method = new ReflectionMethod($gateway, 'sign');
        $method->setAccessible(true);
        $parameters = 'eyJEU19NRVJDSEFOVF9BTU9VTlQiOiI5OTkiLCJEU19NRVJDSEFOVF9PUkRFUiI6IjEyMzQ1Njc4OTAiLCJEU19NRVJDSEFOVF9NRVJDSEFOVENPREUiOiI5OTkwMDg4ODEiLCJEU19NRVJDSEFOVF9DVVJSRU5DWSI6Ijk3OCIsIkRTX01FUkNIQU5UX1RSQU5TQUNUSU9OVFlQRSI6IjAiLCJEU19NRVJDSEFOVF9URVJNSU5BTCI6IjEiLCJEU19NRVJDSEFOVF9NRVJDSEFOVFVSTCI6Imh0dHA6XC9cL3d3dy5wcnVlYmEuY29tXC91cmxOb3RpZmljYWNpb24ucGhwIiwiRFNfTUVSQ0hBTlRfVVJMT0siOiJodHRwOlwvXC93d3cucHJ1ZWJhLmNvbVwvdXJsT0sucGhwIiwiRFNfTUVSQ0hBTlRfVVJMS08iOiJodHRwOlwvXC93d3cucHJ1ZWJhLmNvbVwvdXJsS08ucGhwIn0';

        $signature = $method->invoke($gateway, $parameters, '1234567890');

        self::assertSame('Vjo02eSWq249IeZZp3R-ArFnGLhKY0OuzDDlx1BuVtZDC2yhczA7_11uZhsYzLZBCMFAz8u8uzGDX3AErHKmmw', $signature);
    }
}
