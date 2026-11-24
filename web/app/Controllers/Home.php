<?php

namespace App\Controllers;

use App\Libraries\EventCatalog;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home', [
            'events' => (new EventCatalog())->all(),
            'categories' => [
                'conciertos' => ['label' => 'Conciertos', 'icon' => 'music_note'],
                'festivales' => ['label' => 'Festivales', 'icon' => 'festival'],
                'teatro' => ['label' => 'Teatro', 'icon' => 'theater_comedy'],
                'deportes' => ['label' => 'Deportes', 'icon' => 'sports_soccer'],
                'comedia' => ['label' => 'Comedia', 'icon' => 'mic'],
            ],
        ]);
    }
}
