<?php

namespace App\Controllers\Erp;

use App\Controllers\BaseController;
use App\Models\EventoModel;
use CodeIgniter\HTTP\RedirectResponse;

class Events extends BaseController
{
    public function index(): string
    {
        $events = db_connect()->query(
            "SELECT e.*,
                COALESCE((SELECT SUM(te.aforo) FROM tipos_entrada te WHERE te.evento_id = e.id), 0) AS capacidad,
                COALESCE((SELECT COUNT(*) FROM entradas en JOIN tipos_entrada te2 ON te2.id = en.tipo_entrada_id WHERE te2.evento_id = e.id), 0) AS vendidos,
                COALESCE((SELECT COUNT(DISTINCT en2.usuario_id) FROM entradas en2 JOIN tipos_entrada te3 ON te3.id = en2.tipo_entrada_id WHERE te3.evento_id = e.id), 0) AS asistentes,
                COALESCE((SELECT COUNT(DISTINCT en3.validada_por) FROM entradas en3 JOIN tipos_entrada te4 ON te4.id = en3.tipo_entrada_id WHERE te4.evento_id = e.id AND en3.validada_por IS NOT NULL), 0) AS empleados
             FROM eventos e
             ORDER BY e.fecha_inicio DESC"
        )->getResultArray();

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
        $soldRow = $db->query(
            'SELECT COUNT(*) AS total FROM entradas en JOIN tipos_entrada te ON te.id = en.tipo_entrada_id WHERE te.evento_id = ?',
            [$id]
        )->getRowArray();
        $sold = (int) ($soldRow['total'] ?? 0);

        if ($sold > 0) {
            return redirect()->route('erp-events')->with('error', 'No se puede eliminar un evento que ya tiene tickets vendidos.');
        }

        $db->transStart();
        $db->table('tipos_entrada')->where('evento_id', $id)->delete();
        $db->table('eventos')->where('id', $id)->delete();
        $db->transComplete();

        return redirect()->route('erp-events')->with('success', 'Evento eliminado correctamente.');
    }

    private function persist(?int $id = null): RedirectResponse
    {
        $creating = $id === null;
        $input = [
            'id'           => $id,
            'nombre'       => trim((string) $this->request->getPost('nombre')),
            'descripcion'  => trim((string) $this->request->getPost('descripcion')),
            'lugar'        => trim((string) $this->request->getPost('lugar')),
            'fecha_inicio' => (string) $this->request->getPost('fecha_inicio'),
            'fecha_fin'    => (string) $this->request->getPost('fecha_fin'),
            'estado'       => (string) $this->request->getPost('estado'),
            'capacidad'    => (string) $this->request->getPost('capacidad'),
        ];

        $rules = [
            'nombre'       => 'required|max_length[150]',
            'descripcion'  => 'required|max_length[2000]',
            'lugar'        => 'required|max_length[200]',
            'fecha_inicio' => 'required',
            'fecha_fin'    => 'required',
            'estado'       => 'required|in_list[borrador,publicado]',
            'capacidad'    => 'required|integer|greater_than[0]',
        ];

        if (! $this->validateData($input, $rules)) {
            return redirect()->route('erp-events')
                ->with('error', 'Revisa los datos del evento.')
                ->with('errors', $this->validator->getErrors())
                ->with('eventInput', $input);
        }

        $start = \DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $input['fecha_inicio']);
        $end = \DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $input['fecha_fin']);
        if (! $start || ! $end || $end < $start) {
            return redirect()->route('erp-events')
                ->with('error', 'La fecha final debe ser posterior a la fecha inicial.')
                ->with('eventInput', $input);
        }

        $eventData = [
            'nombre'       => $input['nombre'],
            'descripcion'  => $input['descripcion'],
            'lugar'        => $input['lugar'],
            'fecha_inicio' => $start->format('Y-m-d H:i:s'),
            'fecha_fin'    => $end->format('Y-m-d H:i:s'),
            'estado'       => $input['estado'],
        ];

        $db = db_connect();
        $db->transStart();
        $model = new EventoModel();
        if ($id === null) {
            $id = (int) $model->insert($eventData, true);
            $db->table('tipos_entrada')->insert([
                'evento_id' => $id,
                'nombre' => 'General',
                'precio' => 0,
                'aforo' => (int) $input['capacidad'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        } else {
            $model->update($id, $eventData);
            $types = $db->table('tipos_entrada')->where('evento_id', $id)->orderBy('id')->get()->getResultArray();
            if ($types === []) {
                $db->table('tipos_entrada')->insert([
                    'evento_id' => $id,
                    'nombre' => 'General',
                    'precio' => 0,
                    'aforo' => (int) $input['capacidad'],
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            } else {
                $otherCapacity = array_sum(array_map(static fn ($type) => (int) $type['aforo'], array_slice($types, 1)));
                $db->table('tipos_entrada')->where('id', $types[0]['id'])->update([
                    'aforo' => max(1, (int) $input['capacidad'] - $otherCapacity),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }
        $db->transComplete();

        return redirect()->route('erp-events')->with('success', $creating ? 'Evento creado correctamente.' : 'Evento guardado correctamente.');
    }
}
