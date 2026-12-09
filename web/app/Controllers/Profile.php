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
        $ticketsByEvent = [];
        foreach ($rows as $row) {
            $event = $catalog->find((int) $row['evento_id'], true);
            if ($event === null) {
                continue;
            }

            $eventId = (string) $row['evento_id'];
            if (! isset($ticketsByEvent[$eventId])) {
                $ticketsByEvent[$eventId] = [
                    'id' => $eventId, 'title' => $event['title'], 'category' => $event['label'],
                    'date' => $event['date'], 'city' => $event['city'], 'image' => $event['image'],
                    'image_url' => $event['image_url'], 'quantity' => 0, 'ticket_type' => $row['ticket_type'],
                    'codes' => [], 'qrs' => [], 'share_urls' => [], 'ticket_types' => [], 'used_at' => null,
                ];
            }
            $ticketsByEvent[$eventId]['quantity']++;
            $ticketsByEvent[$eventId]['codes'][] = $row['codigo_qr'];
            $ticketsByEvent[$eventId]['qrs'][] = (new \chillerlan\QRCode\QRCode())->render((string) $row['codigo_qr']);
            $ticketsByEvent[$eventId]['share_urls'][] = url_to('profile.shared-ticket', $this->shareToken((int) $row['id']));
            $ticketsByEvent[$eventId]['ticket_types'][] = $row['ticket_type'];
            if ($row['utilizada_at'] !== null) $ticketsByEvent[$eventId]['used_at'] = $row['utilizada_at'];
        }
        $tickets = array_values($ticketsByEvent);

        return view('profile/tickets', ['tickets' => $tickets]);
    }

    public function sharedTicket(string $token): string|ResponseInterface
    {
        $parts = explode('.', $token, 2);
        if (count($parts) !== 2 || ! ctype_digit($parts[0]) || ! hash_equals($this->shareSignature($parts[0]), $parts[1])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $row = db_connect()->query(
            'SELECT en.id, en.codigo_qr, en.utilizada_at, te.nombre AS ticket_type, e.id AS evento_id
             FROM entradas en INNER JOIN tipos_entrada te ON te.id = en.tipo_entrada_id
             INNER JOIN eventos e ON e.id = te.evento_id WHERE en.id = ?', [(int) $parts[0]]
        )->getRowArray();
        $event = $row ? (new EventCatalog())->find((int) $row['evento_id'], true) : null;
        if ($row === null || $event === null) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        return view('profile/shared_ticket', [
            'event' => $event, 'ticket' => $row,
            'qr' => (new \chillerlan\QRCode\QRCode())->render((string) $row['codigo_qr']),
        ]);
    }

    private function shareToken(int $ticketId): string
    {
        return $ticketId . '.' . $this->shareSignature((string) $ticketId);
    }

    private function shareSignature(string $ticketId): string
    {
        return hash_hmac('sha256', $ticketId, (string) (config('Encryption')->key ?: 'eventik-ticket-share'));
    }

    public function settings(): string|ResponseInterface
    {
        if (! session()->get('user_logged_in')) {
            return redirect()->route('auth.login')->with('loginError', 'Inicia sesion para ver la configuracion.');
        }

        return view('profile/settings', [
            'passwordSuccess' => session()->getFlashdata('passwordSuccess'),
            'passwordErrors'  => session()->getFlashdata('passwordErrors') ?? [],
        ]);
    }

    public function updatePassword(): ResponseInterface
    {
        if (! session()->get('user_logged_in')) {
            return redirect()->route('auth.login')->with('loginError', 'Inicia sesion para cambiar tu contrasena.');
        }

        $rules = [
            'current_password'      => ['label' => 'contrasena actual', 'rules' => 'required'],
            'new_password'          => ['label' => 'nueva contrasena', 'rules' => 'required|min_length[8]|max_length[255]'],
            'password_confirmation' => ['label' => 'confirmacion de contrasena', 'rules' => 'required|matches[new_password]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('passwordErrors', $this->validator->getErrors());
        }

        $model = new UsuarioModel();
        $user = $model->find((int) session()->get('user_id'));
        if ($user === null || ! password_verify((string) $this->request->getPost('current_password'), (string) $user['password'])) {
            return redirect()->back()->withInput()->with('passwordErrors', ['current_password' => 'La contrasena actual no es correcta.']);
        }

        try {
            $model->update((int) session()->get('user_id'), [
                'password' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
            ]);
        } catch (DatabaseException) {
            return redirect()->back()->withInput()->with('passwordErrors', ['database' => 'No se pudo cambiar la contrasena. Intentalo de nuevo.']);
        }

        return redirect()->route('profile.settings')->with('passwordSuccess', 'Tu contrasena se ha cambiado correctamente.');
    }

    public function deleteAccount(): ResponseInterface
    {
        if (! session()->get('user_logged_in')) {
            return redirect()->route('auth.login');
        }

        $userId = (int) session()->get('user_id');
        $db = db_connect();
        $db->transStart();
        $db->table('entradas')->where('usuario_id', $userId)->delete();
        $db->table('tokens_acceso')->where('usuario_id', $userId)->delete();
        $db->table('usuarios')->where('id', $userId)->delete();
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->route('profile.settings')->with('passwordErrors', ['database' => 'No se pudo eliminar la cuenta. Intentalo de nuevo.']);
        }

        session()->destroy();
        return redirect()->route('home')->with('success', 'Tu cuenta se ha eliminado correctamente.');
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
