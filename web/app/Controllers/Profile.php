<?php

namespace App\Controllers;

class Profile extends BaseController
{
    public function index(): string
    {
        return view('profile/index', [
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
