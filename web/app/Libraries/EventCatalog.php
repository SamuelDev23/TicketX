<?php

namespace App\Libraries;

final class EventCatalog
{
    /** @return list<array<string, mixed>> */
    public function all(bool $includeEnded = false): array
    {
        $db = db_connect();
        $query = $db->table('eventos')
            ->where('estado', 'publicado')
            ->where('eventos.aforo > (SELECT COUNT(*) FROM entradas en JOIN tipos_entrada te2 ON te2.id = en.tipo_entrada_id WHERE te2.evento_id = eventos.id)', null, false);

        if (! $includeEnded) {
            $query->where('fecha_fin >=', date('Y-m-d H:i:s'));
        }

        $rows = $query
            ->orderBy('fecha_inicio', 'ASC')
            ->get()
            ->getResultArray();

        if ($rows === []) {
            return [];
        }

        $ids = array_map(static fn (array $row): int => (int) $row['id'], $rows);
        $typesByEvent = [];
        foreach ($db->table('tipos_entrada')->whereIn('evento_id', $ids)->orderBy('evento_id')->orderBy('id')->get()->getResultArray() as $type) {
            $typesByEvent[(int) $type['evento_id']][strtolower((string) $type['nombre'])] = $type;
        }

        $imagesByEvent = [];
        $legacyImagesByEvent = [];
        if ($db->tableExists('evento_imagenes')) {
            foreach ($db->table('evento_imagenes')->whereIn('evento_id', $ids)->orderBy('evento_id')->orderBy('orden')->get()->getResultArray() as $image) {
                $imagesByEvent[(int) $image['evento_id']][] = asset_url($image['ruta']);
                $legacyImagesByEvent[(int) $image['evento_id']][] = '../../' . ltrim($image['ruta'], '/');
            }
        }

        $events = [];
        foreach ($rows as $index => $row) {
            $typePrices = $typesByEvent[(int) $row['id']] ?? [];
            $category = strtolower((string) ($row['categoria'] ?? 'conciertos'));
            $generalPrice = (float) ($typePrices['general']['precio'] ?? 0);
            $fallbackImage = [
                'conciertos' => 'hero-concert.jpg',
                'festivales' => 'festival.jpg',
                'teatro'     => 'theatre.jpg',
                'deportes'   => 'sports.jpg',
                'comedia'    => 'comedy.jpg',
            ][$category] ?? 'festival.jpg';
            $images = $imagesByEvent[(int) $row['id']] ?? [asset_url('assets/images/' . $fallbackImage)];
            $legacyImages = $legacyImagesByEvent[(int) $row['id']] ?? [$fallbackImage];

            $events[] = [
                'id'                  => (string) $row['id'],
                'title'               => $row['nombre'],
                'category'            => $category,
                'label'               => $this->categoryLabel($category),
                'date'                => $this->formatDateRange($row['fecha_inicio'], $row['fecha_fin']),
                'year'                => date('Y', strtotime((string) $row['fecha_inicio'])),
                'starts_at'           => date('Y-m-d', strtotime($row['fecha_inicio'])),
                'ends_at'             => date('Y-m-d', strtotime($row['fecha_fin'])),
                'city'                => $row['ciudad'] ?? 'Madrid',
                'venue'               => $row['lugar'],
                'price'               => $generalPrice,
                'image'               => $legacyImages[0],
                'image_url'           => $images[0],
                'images'              => $images,
                'featured'            => $index === 0,
                'description'         => $row['descripcion'] ?? '',
                'lineup'              => $row['lineup'] ?? '',
                'faq'                 => $row['preguntas_frecuentes'] ?? '',
                'minimum_age'         => (int) ($row['edad_minima'] ?? 0),
                'ticket_prices'       => [
                    'general' => $generalPrice,
                    'vip'     => (float) ($typePrices['vip']['precio'] ?? 0),
                    'premium' => (float) ($typePrices['premium']['precio'] ?? 0),
                ],
            ];
        }

        return $events;
    }

    /** @return array<string, mixed>|null */
    public function find(string $id, bool $includeEnded = false): ?array
    {
        foreach ($this->all($includeEnded) as $event) {
            if ((string) $event['id'] === $id) {
                return $event;
            }
        }

        return null;
    }

    private function categoryLabel(string $category): string
    {
        return [
            'conciertos' => 'Concierto',
            'festivales' => 'Festival',
            'teatro'     => 'Teatro',
            'deportes'   => 'Deportes',
            'comedia'    => 'Comedia',
        ][$category] ?? ucfirst($category);
    }

    private function formatDateRange(string $start, string $end): string
    {
        $months = [1 => 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        $startDate = new \DateTimeImmutable($start);
        $endDate = new \DateTimeImmutable($end);
        $startText = $startDate->format('j') . ' ' . $months[(int) $startDate->format('n')];
        $endText = $endDate->format('j') . ' ' . $months[(int) $endDate->format('n')];

        return $startDate->format('Y-m-d') === $endDate->format('Y-m-d') ? $startText : $startText . ' – ' . $endText;
    }
}
