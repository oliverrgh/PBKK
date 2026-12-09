<?php

use App\Filters\AuthFilter;
use App\Filters\GuestFilter;
use App\Filters\RoleFilter;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Test\CIUnitTestCase;

final class SecurityAndAuthFilterTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('shopease');
        session()->destroy();
    }

    public function testAuthFilterRedirectsUnauthenticatedUserToLogin(): void
    {
        $filter   = new AuthFilter();
        $request  = service('incomingrequest');
        $response = $filter->before($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertStringContainsString('/login', (string) $response->getHeaderLine('Location'));
    }

    public function testRoleFilterBlocksCustomerAccessingAdminRoute(): void
    {
        session()->set([
            'is_logged_in' => true,
            'user_id'      => 3,
            'user_name'    => 'Budi Santoso',
            'user_email'   => 'budi@shopease.test',
            'user_role'    => 'customer',
        ]);

        $filter   = new RoleFilter();
        $request  = service('incomingrequest');
        $response = $filter->before($request, ['admin']);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertSame(403, $response->getStatusCode());
    }

    public function testRoleFilterBlocksOperatorAccessingAdminOnlyRoute(): void
    {
        session()->set([
            'is_logged_in' => true,
            'user_id'      => 2,
            'user_name'    => 'Operator Gudang',
            'user_email'   => 'operator@shopease.test',
            'user_role'    => 'operator',
        ]);

        $filter   = new RoleFilter();
        $request  = service('incomingrequest');
        $response = $filter->before($request, ['admin']);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertSame(403, $response->getStatusCode());
    }

    public function testRoleFilterAllowsOperatorAccessingSharedOrderRoute(): void
    {
        session()->set([
            'is_logged_in' => true,
            'user_id'      => 2,
            'user_name'    => 'Operator Gudang',
            'user_email'   => 'operator@shopease.test',
            'user_role'    => 'operator',
        ]);

        $filter   = new RoleFilter();
        $request  = service('incomingrequest');
        $response = $filter->before($request, ['admin', 'operator']);

        $this->assertNull($response);
    }

    public function testGuestFilterRedirectsLoggedInAdminToDashboard(): void
    {
        session()->set([
            'is_logged_in' => true,
            'user_id'      => 1,
            'user_role'    => 'admin',
        ]);

        $filter   = new GuestFilter();
        $request  = service('incomingrequest');
        $response = $filter->before($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertStringContainsString('/admin/dashboard', (string) $response->getHeaderLine('Location'));
    }

    public function testHelpersFormatRupiahAndSlug(): void
    {
        $this->assertSame('Rp 899.000', format_rupiah(899000));
        $this->assertSame('Rp 0', format_rupiah(0));
        $this->assertSame('headphone-wireless-studio-pro', make_slug('Headphone Wireless Studio Pro!'));
        $this->assertStringContainsString('Menunggu Pembayaran', order_status_badge('pending_payment'));
        $this->assertStringContainsString('Terverifikasi', payment_status_badge('verified'));
    }
}
