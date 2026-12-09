<?php

use App\Filters\AuthFilter;
use App\Filters\GuestFilter;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Test\CIUnitTestCase;

final class AuthFilterRbacTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('shopease');
        session()->destroy();
    }

    public function testGuestIsRedirectedToLoginWhenAccessingProtectedPage(): void
    {
        $filter   = new AuthFilter();
        $request  = service('incomingrequest');
        $response = $filter->before($request, ['admin']);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertStringContainsString('/login', (string) $response->getHeaderLine('Location'));
    }

    public function testCustomerGets403WhenAccessingAdminOrOperatorRoute(): void
    {
        session()->set([
            'is_logged_in' => true,
            'user_id'      => 3,
            'user_name'    => 'Budi Santoso',
            'user_role'    => 'customer',
        ]);

        $filter  = new AuthFilter();
        $request = service('incomingrequest');

        $adminResp = $filter->before($request, ['admin']);
        $this->assertInstanceOf(ResponseInterface::class, $adminResp);
        $this->assertSame(403, $adminResp->getStatusCode());

        $opResp = $filter->before($request, ['operator']);
        $this->assertInstanceOf(ResponseInterface::class, $opResp);
        $this->assertSame(403, $opResp->getStatusCode());

        // Allowed on customer route
        $this->assertNull($filter->before($request, ['customer']));
    }

    public function testOperatorGets403OnAdminRouteButAllowedOnOperatorRoute(): void
    {
        session()->set([
            'is_logged_in' => true,
            'user_id'      => 2,
            'user_name'    => 'Operator Gudang',
            'user_role'    => 'operator',
        ]);

        $filter  = new AuthFilter();
        $request = service('incomingrequest');

        $adminResp = $filter->before($request, ['admin']);
        $this->assertInstanceOf(ResponseInterface::class, $adminResp);
        $this->assertSame(403, $adminResp->getStatusCode());

        $this->assertNull($filter->before($request, ['operator']));
    }

    public function testGuestFilterRedirectsAuthenticatedUserByRole(): void
    {
        $filter  = new GuestFilter();
        $request = service('incomingrequest');

        session()->set(['is_logged_in' => true, 'user_id' => 1, 'user_role' => 'admin']);
        $respAdmin = $filter->before($request);
        $this->assertInstanceOf(RedirectResponse::class, $respAdmin);
        $this->assertStringContainsString('/admin', (string) $respAdmin->getHeaderLine('Location'));

        session()->set(['is_logged_in' => true, 'user_id' => 2, 'user_role' => 'operator']);
        $respOp = $filter->before($request);
        $this->assertInstanceOf(RedirectResponse::class, $respOp);
        $this->assertStringContainsString('/operator', (string) $respOp->getHeaderLine('Location'));
    }
}
