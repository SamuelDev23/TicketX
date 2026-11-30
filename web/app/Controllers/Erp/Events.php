<?php

namespace App\Controllers\Erp;

use App\Controllers\BaseController;
use App\Models\EventoModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\HTTP\RedirectResponse;
use RuntimeException;
use Throwable;

class Events extends BaseController
{
    private const MAX_IMAGES = 5;

    private const MAX_IMAGE_SIZE = 5 * 1024 * 1024;

    private const IMAGE_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    public function index(): string
    {
        $db = db_connect();
        $events = $db->query(
            "SELECT e.*,
                e.aforo AS capacidad,
                COALESCE((SELECT COUNT(*) FROM entradas en JOIN tipos_entrada te2 ON te2.id = en.tipo_entrada_id WHERE te2.evento_id = e.id), 0) AS vendidos,
                COALESCE((SELECT COUNT(DISTINCT en2.usuario_id) FROM entradas en2 JOIN tipos_entrada te3 ON te3.id = en2.tipo_entrada_id WHERE te3.evento_id = e.id), 0) AS asistentes,
                COALESCE((SELECT COUNT(DISTINCT en3.validada_por) FROM entradas en3 JOIN tipos_entrada te4 ON te4.id = en3.tipo_entrada_id WHERE te4.evento_id = e.id AND en3.validada_por IS NOT NULL), 0) AS empleados
             FROM eventos e
             ORDER BY e.fecha_inicio DESC"
        )->getResultArray();

        $eventIds = array_map(static fn (array $event): int => (int) $event['id'], $events);
        $ticketTypesByEvent = [];
        if ($eventIds !== []) {
            foreach ($db->table('tipos_entrada')->whereIn('evento_id', $eventIds)->orderBy('evento_id')->orderBy('id')->get()->getResultArray() as $ticketType) {
                $ticketTypesByEvent[(int) $ticketType['evento_id']][] = $ticketType;
            }
        }

        $imagesByEvent = [];
        foreach ($db->table('evento_imagenes')->orderBy('evento_id')->orderBy('orden')->get()->getResultArray() as $image) {
            $image['url'] = asset_url($image['ruta']);
            $imagesByEvent[(int) $image['evento_id']][] = $image;
        }
        foreach ($events as &$event) {
            $event['imagenes'] = $imagesByEvent[(int) $event['id']] ?? [];
            $event['tipos_entrada'] = $ticketTypesByEvent[(int) $event['id']] ?? [];
        }
        unset($event);

        return view('erp/events/index', [
            'events'  => $events,
            'success' => session()->getFlashdata('success'),
            'error'   => session()->getFlashdata('error'),
            'errors'  => session()->getFlashdata('errors') ?? [],
            'old'     => session()->getFlashdata('eventInput') ?? [],
        ]);
    }

    public function create(): RedirectResponse
    {
        return $this->persist();
    }

    public function update(int $id): RedirectResponse
    {
        return $this->persist($id);
    }

    public function delete(int $id): RedirectResponse
    {
        $db = db_connect();
        if (! $db->table('eventos')->where('id', $id)->get()->getRowArray()) {
            return redirect()->route('erp-events')->with('error', 'El evento indicado no existe.');
        }

        $soldRow = $db->query(
            'SELECT COUNT(*) AS total FROM entradas en JOIN tipos_entrada te ON te.id = en.tipo_entrada_id WHERE te.evento_id = ?',
            [$id]
        )->getRowArray();
        if ((int) ($soldRow['total'] ?? 0) > 0) {
            return redirect()->route('erp-events')->with('error', 'No se puede eliminar un evento que ya tiene tickets vendidos.');
        }

        $imagePaths = array_column(
            $db->table('evento_imagenes')->select('ruta')->where('evento_id', $id)->get()->getResultArray(),
            'ruta'
        );

        $db->transStart();
        $db->table('tipos_entrada')->where('evento_id', $id)->delete();
        $db->table('eventos')->where('id', $id)->delete();
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->route('erp-events')->with('error', 'No se pudo eliminar el evento.');
        }

        foreach ($imagePaths as $path) {
            $this->deleteImageFile($path);
        }

        return redirect()->route('erp-events')->with('success', 'Evento eliminado correctamente.');
    }

    private function persist(?int $id = null): RedirectResponse
    {
        $creating = $id === null;
        $db = db_connect();
        if (! $creating && ! $db->table('eventos')->where('id', $id)->get()->getRowArray()) {
            return redirect()->route('erp-events')->with('error', 'El evento indicado no existe.');
        }

        $input = [
            'id'           => $id,
            'nombre'       => trim((string) $this->request->getPost('nombre')),
            'categoria'    => (string) $this->request->getPost('categoria'),
            'descripcion'  => trim((string) $this->request->getPost('descripcion')),
            'lugar'        => trim((string) $this->request->getPost('lugar')),
            'ciudad'       => (string) $this->request->getPost('ciudad'),
            'fecha_inicio' => (string) $this->request->getPost('fecha_inicio'),
            'fecha_fin'    => (string) $this->request->getPost('fecha_fin'),
            'aforo'        => (string) $this->request->getPost('capacidad'),
            'estado'       => (string) $this->request->getPost('estado'),
            'capacidad'    => (string) $this->request->getPost('capacidad'),
            'precio_general' => (string) $this->request->getPost('precio_general'),
            'precio_vip'     => (string) $this->request->getPost('precio_vip'),
            'precio_premium' => (string) $this->request->getPost('precio_premium'),
            'edad_minima'   => (string) $this->request->getPost('edad_minima'),
            'lineup'         => trim((string) $this->request->getPost('lineup')),
            'faq_items' => $this->faqItemsFromRequest(),
        ];

        $rules = [
            'nombre'       => 'required|max_length[150]',
            'categoria'    => 'required|in_list[conciertos,festivales,teatro,deportes,comedia]',
            'descripcion'  => 'required|max_length[2000]',
            'lugar'        => 'required|max_length[200]',
            'ciudad'       => 'required|max_length[100]',
            'fecha_inicio' => 'required',
            'fecha_fin'    => 'required',
            'estado'       => 'required|in_list[borrador,publicado]',
            'capacidad'    => 'required|integer|greater_than[0]',
            'precio_general' => 'required|decimal|greater_than_equal_to[0]',
            'precio_vip'     => 'permit_empty|decimal|greater_than_equal_to[0]',
            'precio_premium' => 'permit_empty|decimal|greater_than_equal_to[0]',
            'edad_minima'   => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
            'lineup'         => 'permit_empty|max_length[5000]',
            'preguntas_frecuentes' => 'permit_empty|max_length[5000]',
        ];

        $faqErrors = [];
        foreach ($input['faq_items'] as $index => $faqItem) {
            if (($faqItem['question'] === '') !== ($faqItem['answer'] === '')) {
                $faqErrors['faq_' . ($index + 1)] = 'Cada pregunta frecuente debe tener pregunta y respuesta.';
            }
        }
        $input['preguntas_frecuentes'] = $this->serializeFaq($input['faq_items']);
        if ($faqErrors !== []) {
            return $this->invalidInput($input, $faqErrors);
        }

        if (! $this->validateData($input, $rules)) {
            return $this->invalidInput($input, $this->validator->getErrors());
        }

        $start = \DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $input['fecha_inicio']);
        $end = \DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $input['fecha_fin']);
        if (! $start || ! $end || $end < $start) {
            return $this->invalidInput($input, ['fecha_fin' => 'La fecha final debe ser posterior a la fecha inicial.']);
        }

        $existingImages = $creating
            ? []
            : $db->table('evento_imagenes')->where('evento_id', $id)->orderBy('orden')->get()->getResultArray();
        $existingById = array_column($existingImages, null, 'id');
        $deleteIds = array_values(array_unique(array_map(
            'intval',
            (array) $this->request->getPost('eliminar_imagenes')
        )));
        $deleteIds = array_values(array_filter($deleteIds, static fn (int $imageId): bool => isset($existingById[$imageId])));

        $uploads = array_values(array_filter(
            $this->request->getFileMultiple('imagenes') ?? [],
            static fn (UploadedFile $file): bool => $file->getError() !== UPLOAD_ERR_NO_FILE
        ));
        $remainingCount = count($existingImages) - count($deleteIds);
        $uploadErrors = $this->validateUploads($uploads, self::MAX_IMAGES - $remainingCount);
        if ($uploadErrors !== []) {
            return $this->invalidInput($input, $uploadErrors);
        }

        $eventData = [
            'nombre'       => $input['nombre'],
            'categoria'    => $input['categoria'],
            'descripcion'  => $input['descripcion'],
            'lugar'        => $input['lugar'],
            'ciudad'       => $input['ciudad'],
            'fecha_inicio' => $start->format('Y-m-d H:i:s'),
            'fecha_fin'    => $end->format('Y-m-d H:i:s'),
            'aforo'        => (int) $input['capacidad'],
            'estado'       => $input['estado'],
            'edad_minima'  => (int) $input['edad_minima'],
            'lineup'       => $input['lineup'] ?: null,
            'preguntas_frecuentes' => $input['preguntas_frecuentes'] ?: null,
        ];

        $newPaths = [];
        $pathsToDelete = [];
        $db->transBegin();

        try {
            $model = new EventoModel();
            if ($creating) {
                $id = (int) $model->insert($eventData, true);
                if ($id <= 0) {
                    throw new RuntimeException('No se pudo crear el evento.');
                }
                $this->syncTicketTypes($id, $input);
            } else {
                $model->update($id, $eventData);
                $this->syncTicketTypes($id, $input);
            }

            if ($deleteIds !== []) {
                foreach ($deleteIds as $deleteId) {
                    $pathsToDelete[] = $existingById[$deleteId]['ruta'];
                }
                $db->table('evento_imagenes')->where('evento_id', $id)->whereIn('id', $deleteIds)->delete();
            }

            $remainingImages = $db->table('evento_imagenes')->where('evento_id', $id)->orderBy('orden')->get()->getResultArray();
            foreach ($remainingImages as $index => $image) {
                $db->table('evento_imagenes')->where('id', $image['id'])->update(['orden' => 100 + $index]);
            }
            foreach ($remainingImages as $index => $image) {
                $db->table('evento_imagenes')->where('id', $image['id'])->update(['orden' => $index]);
            }

            $order = count($remainingImages);
            foreach ($uploads as $file) {
                $extension = self::IMAGE_EXTENSIONS[$file->getMimeType()];
                $relativePath = 'uploads/events/' . $id . '/' . bin2hex(random_bytes(16)) . '.' . $extension;
                $targetDirectory = dirname(FCPATH . $relativePath);
                if (! is_dir($targetDirectory) && ! mkdir($targetDirectory, 0775, true) && ! is_dir($targetDirectory)) {
                    throw new RuntimeException('No se pudo crear la carpeta de imágenes.');
                }

                $file->move($targetDirectory, basename($relativePath));
                $newPaths[] = $relativePath;
                $db->table('evento_imagenes')->insert([
                    'evento_id' => $id,
                    'ruta'      => $relativePath,
                    'orden'     => $order++,
                    'created_at'=> date('Y-m-d H:i:s'),
                ]);
            }

            if (! $db->transStatus()) {
                throw new RuntimeException('La transacción no pudo completarse.');
            }
            $db->transCommit();
        } catch (Throwable) {
            $db->transRollback();
            foreach ($newPaths as $path) {
                $this->deleteImageFile($path);
            }

            return $this->invalidInput($input, ['imagenes' => 'No se pudo guardar el evento o sus imágenes. Inténtalo de nuevo.']);
        }

        foreach ($pathsToDelete as $path) {
            $this->deleteImageFile($path);
        }

        return redirect()->route('erp-events')->with('success', $creating ? 'Evento creado correctamente.' : 'Evento guardado correctamente.');
    }

    /**
     * @param list<UploadedFile> $uploads
     * @return array<string, string>
     */
    private function validateUploads(array $uploads, int $availableSlots): array
    {
        if (count($uploads) > max(0, $availableSlots)) {
            return ['imagenes' => 'Cada evento puede tener un máximo de 5 imágenes.'];
        }

        foreach ($uploads as $file) {
            if (! $file->isValid() || $file->hasMoved()) {
                return ['imagenes' => 'Una de las imágenes no se pudo subir correctamente.'];
            }
            if ($file->getSize() > self::MAX_IMAGE_SIZE) {
                return ['imagenes' => 'Cada imagen debe ocupar 5 MB como máximo.'];
            }
            if (! isset(self::IMAGE_EXTENSIONS[$file->getMimeType()])) {
                return ['imagenes' => 'Solo se permiten imágenes JPEG, PNG o WebP.'];
            }
        }

        return [];
    }

    /** @return list<array{question:string,answer:string}> */
    private function faqItemsFromRequest(): array
    {
        $questions = (array) $this->request->getPost('faq_question');
        $answers = (array) $this->request->getPost('faq_answer');
        $items = [];
        $count = max(count($questions), count($answers));
        for ($index = 0; $index < $count; $index++) {
            $items[] = [
                'question' => trim((string) ($questions[$index] ?? '')),
                'answer' => trim((string) ($answers[$index] ?? '')),
            ];
        }
        return $items;
    }

    /** @param list<array{question:string,answer:string}> $items */
    private function serializeFaq(array $items): string
    {
        $lines = [];
        foreach ($items as $item) {
            if ($item['question'] === '' && $item['answer'] === '') continue;
            $question = rtrim($item['question'], " ?") . '?';
            $lines[] = $question . ' ' . $item['answer'];
        }
        return trim(implode("\n", $lines));
    }

    private function syncTicketTypes(int $eventId, array $input): void
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $ticketTypes = [
            'General' => ['price' => (float) $input['precio_general']],
            'VIP'     => ['price' => (float) $input['precio_vip']],
            'Premium' => ['price' => (float) $input['precio_premium']],
        ];

        foreach ($ticketTypes as $name => $ticketType) {
            $existing = $db->table('tipos_entrada')
                ->where('evento_id', $eventId)
                ->where('nombre', $name)
                ->get()
                ->getRowArray();

            $data = [
                'precio'     => $ticketType['price'],
                'updated_at' => $now,
            ];

            if ($existing === null) {
                $db->table('tipos_entrada')->insert([
                    'evento_id'  => $eventId,
                    'nombre'     => $name,
                    'precio'     => $ticketType['price'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } else {
                $db->table('tipos_entrada')->where('id', $existing['id'])->update($data);
            }
        }
    }

    private function invalidInput(array $input, array $errors): RedirectResponse
    {
        return redirect()->route('erp-events')
            ->with('error', 'Revisa los datos del evento.')
            ->with('errors', $errors)
            ->with('eventInput', $input);
    }

    private function deleteImageFile(string $relativePath): void
    {
        $normalizedPath = str_replace('\\', '/', $relativePath);
        if (! str_starts_with($normalizedPath, 'uploads/events/')) {
            return;
        }

        $fullPath = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $normalizedPath);
        if (is_file($fullPath)) {
            unlink($fullPath);
        }

        $directory = dirname($fullPath);
        if (is_dir($directory) && count(scandir($directory) ?: []) === 2) {
            rmdir($directory);
        }
    }
}
