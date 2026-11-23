<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\ResponseInterface;

class Profile extends BaseController
{
    protected $helpers = ['form', 'url'];

    public function index(): string|ResponseInterface
    {
        if (! session()->get('user_logged_in')) {
            return redirect()->route('auth.login')->with('loginError', 'Inicia sesión para ver tu perfil.');
        }

        try {
            $user = (new UsuarioModel())->find((int) session()->get('user_id'));
        } catch (DatabaseException) {
            return redirect()->route('home')->with('profileError', 'No se pudo cargar el perfil.');
        }

        if ($user === null) {
            session()->destroy();

            return redirect()->route('auth.login')->with('loginError', 'Tu sesión ya no es válida. Inicia sesión de nuevo.');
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
            return redirect()->route('auth.login')->with('loginError', 'Inicia sesiÃ³n para ver tus entradas.');
        }

        // Datos de demostraciÃ³n hasta conectar las compras con la base de datos.
        $tickets = [
            ['id' => 'festival-waves', 'title' => 'Festival Waves 2025', 'category' => 'Festival', 'date' => '12 â€“ 14 Jul 2025', 'city' => 'Madrid, EspaÃ±a', 'image' => 'festival.jpg', 'quantity' => 2, 'ticket_type' => 'Entrada General', 'code' => 'EVT-784392'],
            ['id' => 'sound-night', 'title' => 'Sound Night', 'category' => 'Concierto', 'date' => '25 Jul 2025', 'city' => 'Barcelona, EspaÃ±a', 'image' => 'hero-concert.jpg', 'quantity' => 1, 'ticket_type' => 'Entrada General', 'code' => 'EVT-784393'],
        ];

        return view('profile/tickets', ['tickets' => $tickets]);
    }

    public function update(): ResponseInterface
    {
        if (! session()->get('user_logged_in')) {
            return redirect()->route('auth.login')->with('loginError', 'Inicia sesión para actualizar tu perfil.');
        }

        $rules = [
            'first_name' => ['label' => 'nombre', 'rules' => 'required|max_length[100]'],
            'last_name'  => ['label' => 'apellidos', 'rules' => 'required|max_length[150]'],
            'phone'      => ['label' => 'teléfono', 'rules' => 'permit_empty|max_length[30]'],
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
                'database' => 'No se pudieron guardar los cambios. Inténtalo de nuevo.',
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
