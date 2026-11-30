<?php
namespace App\Controllers;

use App\Libraries\EventCatalog;
use CodeIgniter\Exceptions\PageNotFoundException;

class Events extends BaseController
{
    public function index(): string
    {
        $events = (new EventCatalog())->all();

        $categories = [
            'conciertos' => ['label' => 'Conciertos', 'icon' => 'music_note'],
            'festivales' => ['label' => 'Festivales', 'icon' => 'festival'],
            'teatro' => ['label' => 'Teatro', 'icon' => 'theater_comedy'],
            'deportes' => ['label' => 'Deportes', 'icon' => 'sports_soccer'],
            'comedia' => ['label' => 'Comedia', 'icon' => 'mic'],
        ];

        return view('events/index', [
            'events' => $events,
            'categories' => $categories,
        ]);
    }

    public function show(string $id): string
    {
        $events = (new EventCatalog())->all();
        $event = (new EventCatalog())->find($id);

        if ($event === null) {
            throw PageNotFoundException::forPageNotFound('El evento solicitado no existe.');
        }

        return view('events/show', [
            'event' => $event,
            'events' => $events,
            'categories' => self::categories(),
        ]);
    }

    private static function categories(): array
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
