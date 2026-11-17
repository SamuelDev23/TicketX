<?php

namespace App\Controllers;

use App\Libraries\RedsysGateway;
use App\Libraries\PurchaseMailer;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Redsys;

class Checkout extends BaseController
{
    public function show(string $id): string
    {
        $event = $this->findEvent($id);
        $selection = $this->selection($event, (array) $this->request->getGet());
        $redsys = new RedsysGateway(config(Redsys::class));

        return view('checkout/index', [
            'event' => $event,
            'events' => require APPPATH . 'Data/events.php',
            'categories' => $this->categories(),
            'selection' => $selection,
            'redsysReady' => $redsys->isConfigured(),
            'paymentError' => session()->getFlashdata('payment_error'),
        ]);
    }

    public function start(string $id)
    {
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
        $successful = $verified !== null && is_numeric($responseCode) && (int) $responseCode >= 0 && (int) $responseCode <= 99;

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
        $prices = [
            'general' => (int) $event['price'],
            'vip' => (int) $event['price'] + 50,
            'premium' => (int) $event['price'] + 105,
        ];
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
        foreach (require APPPATH . 'Data/events.php' as $event) {
            if ($event['id'] === $id) {
                return $event;
            }
        }

        return null;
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
