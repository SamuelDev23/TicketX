<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home', [
            'events' => require APPPATH . 'Data/events.php',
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
