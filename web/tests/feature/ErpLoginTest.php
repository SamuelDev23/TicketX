<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class ErpLoginTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testErpEntryPointShowsLogin(): void
    {
        $result = $this->get('/erp');

        $result->assertOK();
        $result->assertSee('TicketX');
        $result->assertSee('Correo electrónico');
        $result->assertSee('Iniciar sesión');
    }

    public function testLoginRejectsEmptyFields(): void
    {
        $result = $this
            ->withRoutes([
                ['POST', 'erp/login', 'Erp\Auth::login'],
            ])
            ->post('/erp/login', [
            'email' => '',
            'password' => '',
        ]);

        $result->assertOK();
        $result->assertSee('Correo electrónico');
        $result->assertSee('Contraseña');
        $result->assertSee('has-error');
    }

    public function testDashboardRedirectsGuestsToLogin(): void
    {
        $result = $this->get('/erp/dashboard');

        $result->assertRedirectTo('/erp');
    }

    public function testDashboardRejectsLoggedInNonAdminUsers(): void
    {
        $result = $this
            ->withSession([
                'user_logged_in' => true,
                'erp_is_admin'   => false,
                'user_role'      => 'acceso',
            ])
            ->get('/erp/dashboard');

        $result->assertRedirectTo('/erp/sin-permiso');
    }

}
