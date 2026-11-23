<?php

namespace App\Controllers\Erp;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\RedirectResponse;

class Employees extends BaseController
{
    private const EMPLOYEE_ROLES = ['empleado', 'acceso', 'coordinador'];

    public function index(): string
    {
        $employees = db_connect()->table('usuarios')
            ->select('id, nombre, apellidos, correo, telefono, dni, rol, created_at, updated_at')
            ->whereIn('rol', self::EMPLOYEE_ROLES)
            ->orderBy('nombre')
            ->orderBy('apellidos')
            ->get()
            ->getResultArray();

        return view('erp/employees/index', [
            'employees' => $employees,
            'success'   => session()->getFlashdata('success'),
            'error'     => session()->getFlashdata('error'),
            'errors'    => session()->getFlashdata('errors') ?? [],
            'old'       => session()->getFlashdata('employeeInput') ?? [],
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
        $employee = $this->findEmployee($id);
        if ($employee === null) {
            return redirect()->route('erp-employees')->with('error', 'El empleado indicado no existe.');
        }

        if ($id === (int) session()->get('user_id')) {
            return redirect()->route('erp-employees')->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        $db = db_connect();
        if ($db->table('entradas')->where('usuario_id', $id)->countAllResults() > 0) {
            return redirect()->route('erp-employees')->with('error', 'No se puede eliminar este empleado porque tiene tickets asociados.');
        }

        try {
            (new UsuarioModel())->delete($id);
        } catch (DatabaseException) {
            return redirect()->route('erp-employees')->with('error', 'No se pudo eliminar el empleado porque tiene datos asociados.');
        }

        return redirect()->route('erp-employees')->with('success', 'Empleado eliminado correctamente.');
    }

    private function persist(?int $id = null): RedirectResponse
    {
        $creating = $id === null;
        if (! $creating && $this->findEmployee($id) === null) {
            return redirect()->route('erp-employees')->with('error', 'El empleado indicado no existe.');
        }

        $input = [
            'id'                    => $id,
            'nombre'                => trim((string) $this->request->getPost('nombre')),
            'apellidos'             => trim((string) $this->request->getPost('apellidos')),
            'correo'                => strtolower(trim((string) $this->request->getPost('correo'))),
            'telefono'              => trim((string) $this->request->getPost('telefono')),
            'dni'                   => strtoupper(trim((string) $this->request->getPost('dni'))),
            'rol'                   => strtolower(trim((string) $this->request->getPost('rol'))),
            'password'              => (string) $this->request->getPost('password'),
            'password_confirmation' => (string) $this->request->getPost('password_confirmation'),
        ];

        $passwordRules = $creating
            ? 'required|min_length[8]|max_length[255]|matches[password_confirmation]'
            : 'permit_empty|min_length[8]|max_length[255]|matches[password_confirmation]';
        $rules = [
            'nombre'                => 'required|max_length[100]',
            'apellidos'             => 'required|max_length[150]',
            'correo'                => 'required|valid_email|max_length[150]',
            'telefono'              => 'permit_empty|max_length[30]',
            'dni'                   => 'permit_empty|max_length[15]',
            'rol'                   => 'required|in_list[empleado,acceso,coordinador]',
            'password'              => $passwordRules,
            'password_confirmation' => $creating ? 'required|max_length[255]' : 'permit_empty|max_length[255]',
        ];

        if (! $this->validateData($input, $rules)) {
            return $this->invalidInput($input, $this->validator->getErrors());
        }

        $db = db_connect();
        $emailOwner = $db->table('usuarios')->select('id')->where('correo', $input['correo'])->get()->getRowArray();
        if ($emailOwner !== null && (int) $emailOwner['id'] !== (int) $id) {
            return $this->invalidInput($input, ['correo' => 'Ya existe una cuenta con este correo electrónico.']);
        }

        if ($input['dni'] !== '') {
            $dniOwner = $db->table('usuarios')->select('id')->where('dni', $input['dni'])->get()->getRowArray();
            if ($dniOwner !== null && (int) $dniOwner['id'] !== (int) $id) {
                return $this->invalidInput($input, ['dni' => 'Ya existe una cuenta con este DNI.']);
            }
        }

        $data = [
            'nombre'    => $input['nombre'],
            'apellidos' => $input['apellidos'],
            'correo'    => $input['correo'],
            'telefono'  => $input['telefono'] !== '' ? $input['telefono'] : null,
            'dni'       => $input['dni'] !== '' ? $input['dni'] : null,
            'rol'       => $input['rol'],
        ];
        if ($input['password'] !== '') {
            $data['password'] = password_hash($input['password'], PASSWORD_DEFAULT);
        }

        try {
            $model = new UsuarioModel();
            if ($creating) {
                $model->insert($data);
            } else {
                $model->update($id, $data);
                $this->refreshCurrentUserSession($id, $data);
            }
        } catch (DatabaseException) {
            return $this->invalidInput($input, ['database' => 'No se pudo guardar el empleado. Revisa los datos e inténtalo de nuevo.']);
        }

        return redirect()->route('erp-employees')->with('success', $creating ? 'Empleado creado correctamente.' : 'Empleado actualizado correctamente.');
    }

    private function invalidInput(array $input, array $errors): RedirectResponse
    {
        unset($input['password'], $input['password_confirmation']);

        return redirect()->route('erp-employees')
            ->with('error', 'Revisa los datos del empleado.')
            ->with('errors', $errors)
            ->with('employeeInput', $input);
    }

    private function findEmployee(int $id): ?array
    {
        return db_connect()->table('usuarios')
            ->where('id', $id)
            ->whereIn('rol', self::EMPLOYEE_ROLES)
            ->get()
            ->getRowArray();
    }

    private function refreshCurrentUserSession(int $id, array $data): void
    {
        if ($id !== (int) session()->get('user_id')) {
            return;
        }

        session()->set([
            'user_name'     => trim($data['nombre'] . ' ' . $data['apellidos']),
            'user_email'    => $data['correo'],
            'user_role'     => $data['rol'],
            'erp_is_admin'  => $data['rol'] === 'coordinador',
            'erp_user_name' => trim($data['nombre'] . ' ' . $data['apellidos']),
            'erp_user_role' => $data['rol'],
        ]);
    }
}
