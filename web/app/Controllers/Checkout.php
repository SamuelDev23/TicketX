<?php

namespace App\Controllers;

use App\Libraries\RedsysGateway;
use App\Libraries\PurchaseMailer;
use App\Libraries\PayPalGateway;
use App\Libraries\EventCatalog;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Redsys;
use Config\PayPal;

class Checkout extends BaseController
{
    public function show(string $id): string
    {
        $event = $this->findEvent($id);
        $selection = $this->selection($event, (array) $this->request->getGet());
        $redsys = new RedsysGateway(config(Redsys::class));
        $paypal = new PayPalGateway(config(PayPal::class));

        return view('checkout/index', [
            'event' => $event,
            'events' => (new EventCatalog())->all(),
            'categories' => $this->categories(),
            'selection' => $selection,
            'redsysReady' => $redsys->isConfigured(),
            'paypalReady' => $paypal->isConfigured(),
            'paypalClientId' => config(PayPal::class)->clientId,
            'paymentError' => session()->getFlashdata('payment_error'),
        ]);
    }

    public function paypalCreateOrder(string $id)
    {
        if (! session()->get('user_logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Debes iniciar sesion antes de comprar entradas.']);
        }

        $event = $this->findEvent($id);
        $selection = $this->selection($event, (array) $this->request->getPost());
        $paypal = new PayPalGateway(config(PayPal::class));
        if (! $paypal->isConfigured()) {
            return $this->response->setStatusCode(503)->setJSON(['error' => 'PayPal Sandbox no está configurado.']);
        }
        try {
            $order = $paypal->createOrder($selection['totalCents'], $event['title'], $id);
            return $this->response->setJSON(['id' => $order['id'] ?? null]);
        } catch (\Throwable $exception) {
            log_message('error', 'PayPal create order: {message}', ['message' => $exception->getMessage()]);
            return $this->response->setStatusCode(502)->setJSON(['error' => 'No se pudo crear la orden de PayPal.']);
        }
    }

    public function paypalCaptureOrder(string $id)
    {
        if (! session()->get('user_logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Debes iniciar sesion antes de comprar entradas.']);
        }

        $event = $this->findEvent($id);
        $orderId = trim((string) $this->request->getPost('order_id'));
        $paypal = new PayPalGateway(config(PayPal::class));
        if (! $paypal->isConfigured() || $orderId === '') {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Orden de PayPal inválida.']);
        }
        try {
            $capture = $paypal->captureOrder($orderId);
            $status = strtoupper((string) ($capture['status'] ?? ''));
            if ($status !== 'COMPLETED') {
                return $this->response->setStatusCode(402)->setJSON(['error' => 'PayPal no ha completado el pago.']);
            }
            $selection = $this->selection($event, (array) $this->request->getPost());
            $capture['Ds_Order'] = $orderId;
            $mailSent = (new PurchaseMailer())->send($event, $selection, $capture);
            log_message('info', 'PayPal: orden {order} capturada; correo de compra enviado: {sent}.', [
                'order' => $orderId,
                'sent' => $mailSent ? 'sí' : 'no',
            ]);
            session()->set('paypal_verified_' . $orderId, true);
            $query = http_build_query(['event' => $id] + $selection['quantities'] + ['provider' => 'paypal', 'paypal_order' => $orderId]);
            return $this->response->setJSON(['redirect' => url_to('checkout.success') . '?' . $query]);
        } catch (\Throwable $exception) {
            log_message('error', 'PayPal capture order: {message}', ['message' => $exception->getMessage()]);
            return $this->response->setStatusCode(502)->setJSON(['error' => 'No se pudo capturar el pago de PayPal.']);
        }
    }

    public function start(string $id)
    {
        if (! session()->get('user_logged_in')) {
            return redirect()->route('auth.login')->with('loginError', 'Inicia sesion antes de comprar entradas.');
        }

        $event = $this->findEvent($id);
        $selection = $this->selection($event, (array) $this->request->getPost());
        $query = http_build_query($selection['quantities']);
        $checkoutUrl = url_to('checkout.show', $id) . '?' . $query;
        $redsys = new RedsysGateway(config(Redsys::class));

        if (! $redsys->isConfigured()) {
            return redirect()->to($checkoutUrl)->with('payment_error', 'La pasarela está preparada, pero faltan las credenciales de Redsys para continuar.');
        }

        $redirect = $redsys->createRedirect(
            $selection['totalCents'],
            $event['title'] . ' · ' . $selection['count'] . ' entradas',
            url_to('checkout.success') . '?' . http_build_query(['event' => $id] + $selection['quantities']),
            url_to('checkout.failure') . '?' . http_build_query(['event' => $id] + $selection['quantities']),
            url_to('checkout.notify') . '?' . http_build_query(['event' => $id] + $selection['quantities']),
        );

        return view('checkout/redirect', $redirect);
    }

    public function success(): string
    {
        $redsys = new RedsysGateway(config(Redsys::class));
        $parameters = $this->request->getPost('Ds_MerchantParameters') ?? $this->request->getGet('Ds_MerchantParameters');
        $signature = $this->request->getPost('Ds_Signature') ?? $this->request->getGet('Ds_Signature');
        $verified = $redsys->verifyResponse(is_string($parameters) ? $parameters : null, is_string($signature) ? $signature : null);
        $eventId = (string) ($this->request->getGet('event') ?? '');
        $event = $eventId !== '' ? $this->findEventOrNull($eventId) : null;
        $selection = $event !== null ? $this->selection($event, (array) $this->request->getGet()) : null;

        $responseCode = $verified['Ds_Response'] ?? $verified['DS_RESPONSE'] ?? null;
        $paypalOrder = trim((string) $this->request->getGet('paypal_order'));
        $paypalVerified = $this->request->getGet('provider') === 'paypal'
            && $paypalOrder !== ''
            && session()->get('paypal_verified_' . $paypalOrder) === true;
        if ($paypalVerified) {
            session()->remove('paypal_verified_' . $paypalOrder);
        }
        $successful = $paypalVerified || ($verified !== null && is_numeric($responseCode) && (int) $responseCode >= 0 && (int) $responseCode <= 99);

        if ($successful && $event !== null && $selection !== null && session()->get('user_logged_in')) {
            $paymentReference = $paypalOrder !== ''
                ? $paypalOrder
                : (string) ($verified['Ds_Order'] ?? $verified['DS_ORDER'] ?? 'redsys');
            $this->recordPurchase($event, $selection, $paymentReference);
        }

        return view('checkout/result', [
            'success' => $successful,
            'event' => $event,
            'selection' => $selection,
            'categories' => $this->categories(),
            'response' => $verified,
        ]);
    }

    public function failure(): string
    {
        $eventId = (string) ($this->request->getGet('event') ?? '');

        return view('checkout/result', [
            'success' => false,
            'event' => $eventId !== '' ? $this->findEventOrNull($eventId) : null,
            'selection' => null,
            'categories' => $this->categories(),
            'response' => null,
        ]);
    }

    public function notify()
    {
        $redsys = new RedsysGateway(config(Redsys::class));
        $parameters = $this->request->getPost('Ds_MerchantParameters');
        $signature = $this->request->getPost('Ds_Signature');
        $verified = $redsys->verifyResponse(is_string($parameters) ? $parameters : null, is_string($signature) ? $signature : null);

        if ($verified === null) {
            log_message('warning', 'Redsys: notificación rechazada por firma inválida.');

            return $this->response->setStatusCode(400)->setBody('KO');
        }

        $responseCode = $verified['Ds_Response'] ?? $verified['DS_RESPONSE'] ?? null;
        $successful = is_numeric($responseCode) && (int) $responseCode >= 0 && (int) $responseCode <= 99;

        if ($successful) {
            $eventId = (string) ($this->request->getGet('event') ?? '');
            $event = $eventId !== '' ? $this->findEventOrNull($eventId) : null;
            if ($event !== null) {
                $selection = $this->selection($event, (array) $this->request->getGet());
                (new PurchaseMailer())->send($event, $selection, $verified);
            }
        }

        // Punto de integración futuro: actualizar aquí el pedido persistido solo si $successful es true.
        log_message('info', 'Redsys: notificación válida para el pedido {order}; autorizada: {successful}.', [
            'order' => $verified['Ds_Order'] ?? $verified['DS_ORDER'] ?? 'desconocido',
            'successful' => $successful ? 'sí' : 'no',
        ]);

        return $this->response->setStatusCode(200)->setBody('OK');
    }

    /** @param array<string, mixed> $source */
    private function selection(array $event, array $source): array
    {
        $prices = array_map(static fn (mixed $price): int => (int) $price, $event['ticket_prices']);
        $labels = ['general' => 'Entrada General', 'vip' => 'Entrada VIP', 'premium' => 'Entrada Premium'];
        $quantities = [];
        $items = [];
        $count = 0;
        $total = 0;

        foreach ($prices as $key => $price) {
            $default = $key === 'general' ? 1 : 0;
            $quantity = filter_var($source[$key] ?? $default, FILTER_VALIDATE_INT, ['options' => ['default' => $default, 'min_range' => 0, 'max_range' => 10]]);
            $quantity = is_int($quantity) ? $quantity : $default;
            $quantities[$key] = $quantity;
            if ($quantity > 0) {
                $items[] = ['key' => $key, 'label' => $labels[$key], 'price' => $price, 'quantity' => $quantity, 'subtotal' => $price * $quantity];
                $count += $quantity;
                $total += $price * $quantity;
            }
        }

        if ($count < 1 || $count > 10) {
            $quantities = ['general' => 1, 'vip' => 0, 'premium' => 0];
            $items = [['key' => 'general', 'label' => $labels['general'], 'price' => $prices['general'], 'quantity' => 1, 'subtotal' => $prices['general']]];
            $count = 1;
            $total = $prices['general'];
        }

        return ['quantities' => $quantities, 'items' => $items, 'count' => $count, 'total' => $total, 'totalCents' => $total * 100];
    }

    private function findEvent(string $id): array
    {
        $event = $this->findEventOrNull($id);
        if ($event === null) {
            throw PageNotFoundException::forPageNotFound('El evento solicitado no existe.');
        }

        return $event;
    }

    private function findEventOrNull(string $id): ?array
    {
        return (new EventCatalog())->find($id);
    }

    /** @param array<string, mixed> $selection */
    private function recordPurchase(array $event, array $selection, string $paymentReference): void
    {
        $userId = (int) session()->get('user_id');
        if ($userId < 1) {
            return;
        }

        $db = db_connect();
        $types = $db->table('tipos_entrada')
            ->where('evento_id', (int) $event['id'])
            ->get()
            ->getResultArray();
        $typeIds = [];
        foreach ($types as $type) {
            $typeIds[strtolower((string) $type['nombre'])] = (int) $type['id'];
        }

        $labels = ['general' => 'entrada general', 'vip' => 'entrada vip', 'premium' => 'entrada premium'];
        $db->transStart();
        foreach ($selection['quantities'] as $key => $quantity) {
            $typeId = $typeIds[$labels[$key]] ?? null;
            if ($typeId === null) {
                continue;
            }

            for ($index = 0; $index < (int) $quantity; $index++) {
                $qrCode = hash('sha256', $paymentReference . ':' . $userId . ':' . $event['id'] . ':' . $key . ':' . $index);
                if ($db->table('entradas')->where('codigo_qr', $qrCode)->countAllResults() > 0) {
                    continue;
                }

                $db->table('entradas')->insert([
                    'usuario_id'      => $userId,
                    'tipo_entrada_id' => $typeId,
                    'codigo_qr'       => $qrCode,
                    'created_at'      => date('Y-m-d H:i:s'),
                    'updated_at'      => date('Y-m-d H:i:s'),
                ]);
            }
        }
        $db->transComplete();
    }

    private function categories(): array
    {
        return [
            'conciertos' => ['label' => 'Conciertos', 'icon' => 'music_note'],
            'festivales' => ['label' => 'Festivales', 'icon' => 'festival'],
            'teatro' => ['label' => 'Teatro', 'icon' => 'theater_comedy'],
            'deportes' => ['label' => 'Deportes', 'icon' => 'sports_soccer'],
            'comedia' => ['label' => 'Comedia', 'icon' => 'mic'],
        ];
    }
}
