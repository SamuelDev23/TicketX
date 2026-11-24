<?php

namespace App\Controllers;

use App\Libraries\EventCatalog;
use App\Models\UsuarioModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\ResponseInterface;

class Profile extends BaseController
{
    protected $helpers = ['form', 'url'];

    public function index(): string|ResponseInterface
    {
        if (! session()->get('user_logged_in')) {
            return redirect()->route('auth.login')->with('loginError', 'Inicia sesion para ver tu perfil.');
        }

        try {
            $user = (new UsuarioModel())->find((int) session()->get('user_id'));
        } catch (DatabaseException) {
            return redirect()->route('home')->with('profileError', 'No se pudo cargar el perfil.');
        }

        if ($user === null) {
            session()->destroy();
            return redirect()->route('auth.login')->with('loginError', 'Tu sesion ya no es valida. Inicia sesion de nuevo.');
        }

        return view('profile/index', [
            'user'           => $user,
            'profileSuccess' => session()->getFlashdata('profileSuccess'),
            'profileErrors'  => session()->getFlashdata('profileErrors') ?? [],
        ]);
    }

    public function tickets(): string|ResponseInterface
    {
        if (! session()->get('user_logged_in')) {
            return redirect()->route('auth.login')->with('loginError', 'Inicia sesion para ver tus entradas.');
        }

        $rows = db_connect()->query(
            'SELECT en.id, en.codigo_qr, en.utilizada_at, te.nombre AS ticket_type,
                    e.id AS evento_id
             FROM entradas en
             INNER JOIN tipos_entrada te ON te.id = en.tipo_entrada_id
             INNER JOIN eventos e ON e.id = te.evento_id
             WHERE en.usuario_id = ?
             ORDER BY e.fecha_inicio DESC, en.id DESC',
            [(int) session()->get('user_id')]
        )->getResultArray();

        $catalog = new EventCatalog();
        $tickets = [];
        foreach ($rows as $row) {
            $event = $catalog->find((int) $row['evento_id']);
            if ($event === null) {
                continue;
            }

            $tickets[] = [
                'id'          => (string) $row['id'],
                'title'       => $event['title'],
                'category'    => $event['label'],
                'date'        => $event['date'],
                'city'        => $event['city'],
                'image'       => $event['image'],
                'image_url'   => $event['image_url'],
                'quantity'    => 1,
                'ticket_type' => $row['ticket_type'],
                'code'        => $row['codigo_qr'],
                'used_at'     => $row['utilizada_at'],
            ];
        }

        return view('profile/tickets', ['tickets' => $tickets]);
    }

    public function update(): ResponseInterface
    {
        if (! session()->get('user_logged_in')) {
            return redirect()->route('auth.login')->with('loginError', 'Inicia sesion para actualizar tu perfil.');
        }

        $rules = [
            'first_name' => ['label' => 'nombre', 'rules' => 'required|max_length[100]'],
            'last_name'  => ['label' => 'apellidos', 'rules' => 'required|max_length[150]'],
            'phone'      => ['label' => 'telefono', 'rules' => 'permit_empty|max_length[30]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('profileErrors', $this->validator->getErrors());
        }

        $userId = (int) session()->get('user_id');
        $data = [
            'nombre'    => trim((string) $this->request->getPost('first_name')),
            'apellidos' => trim((string) $this->request->getPost('last_name')),
            'telefono'  => trim((string) $this->request->getPost('phone')) ?: null,
        ];

        try {
            (new UsuarioModel())->update($userId, $data);
        } catch (DatabaseException) {
            return redirect()->back()->withInput()->with('profileErrors', [
                'database' => 'No se pudieron guardar los cambios. Intentalo de nuevo.',
            ]);
        }

        $fullName = trim($data['nombre'] . ' ' . $data['apellidos']);
        session()->set([
            'user_name'     => $fullName,
            'erp_user_name' => $fullName,
        ]);

        return redirect()->route('profile')->with('profileSuccess', 'Tus datos se han actualizado correctamente.');
    }
}
