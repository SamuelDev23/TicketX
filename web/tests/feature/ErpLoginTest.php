<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class ErpLoginTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testErpEntryPointRedirectsGuestsToPublicLogin(): void
    {
        $result = $this->get('/erp');

        $result->assertRedirectTo('/login');
    }

    public function testLoginRejectsEmptyFields(): void
    {
        $result = $this
            ->withRoutes([
                ['POST', 'login', 'Auth::login'],
            ])
            ->post('/login', [
                'email' => '',
                'password' => '',
            ]);

        $result->assertOK();
        $result->assertSee('Correo electrónico');
        $result->assertSee('Contraseña');
        $result->assertSee('form-message is-visible');
    }

    public function testDashboardRedirectsGuestsToLogin(): void
    {
        $result = $this->get('/erp/dashboard');

        $result->assertRedirectTo('/login');
    }

    public function testDashboardRejectsLoggedInNonAdminUsers(): void
    {
        $result = $this
            ->withSession([
                'user_logged_in' => true,
                'erp_is_admin'   => false,
                'user_role'      => 'comprador',
            ])
            ->get('/erp/dashboard');

        $result->assertRedirectTo('/erp/sin-permiso');
    }

    public function testEmployeeCanEnterErp(): void
    {
        $result = $this
            ->withSession([
                'user_logged_in' => true,
                'erp_can_access' => true,
                'erp_is_admin'   => false,
                'user_role'      => 'empleado',
            ])
            ->get('/erp');

        $result->assertRedirectTo('/erp/dashboard');
    }

    public function testGuestHeaderDoesNotShowPrivateArea(): void
    {
        $result = $this->get('/');

        $result->assertOK();
        $result->assertDontSee('Área privada');
    }

    public function testAdminHeaderShowsPrivateArea(): void
    {
        $result = $this
            ->withSession([
                'user_logged_in' => true,
                'erp_is_admin'   => true,
                'user_name'      => 'Administrador',
                'user_role'      => 'coordinador',
            ])
            ->get('/');

        $result->assertOK();
        $result->assertSee('Área privada');
        $result->assertSee('erp/dashboard');
    }

}
