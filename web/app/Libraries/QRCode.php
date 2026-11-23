<?php

use chillerlan\QRCode\{QRCode, QROptions};

// probablemente no haga falta
require_once __DIR__.'/../vendor/autoload.php';

/* Genera y devuelve un codigo QR en svg */
function CreateQR(string $data){
    $code=  new QRCode()->render($data);
    return '<img src=' . $code . ' alt="QR Code" />';
}
