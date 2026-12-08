<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $helpers = ['tiketin', 'form', 'url'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    protected function currentUserId(): int
    {
        return (int) session()->get('user_id');
    }

    protected function currentRole(): string
    {
        return (string) session()->get('role');
    }

    /**
     * Portal prefix for management views/links ('admin', 'organizer', or 'officer').
     */
    protected function portalPrefix(): string
    {
        $uriFirst = service('uri')->getSegment(1);
        if (in_array($uriFirst, ['admin', 'organizer', 'officer'], true)) {
            return $uriFirst;
        }

        return match ($this->currentRole()) {
            'admin'     => 'admin',
            'organizer' => 'organizer',
            'officer'   => 'officer',
            default     => 'customer',
        };
    }

    /**
     * Returns organizer ID scope when acting as Event Organizer, or null for Super Admin.
     */
    protected function scopeOrganizerId(): ?int
    {
        return $this->currentRole() === 'admin' ? null : $this->currentUserId();
    }
}
