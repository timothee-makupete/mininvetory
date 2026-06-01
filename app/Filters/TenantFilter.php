<?php

declare(strict_types=1);

namespace App\Filters;

use App\Services\TenantContext;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

/**
 * Ensures tenant context is active and strips any client-supplied company_id.
 */
class TenantFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        /** @var TenantContext $tenant */
        $tenant = service('tenant');

        if (! $tenant->isAuthenticated()) {
            $path = trim($request->getUri()->getPath(), '/');

            if ($path === 'api' || str_starts_with($path, 'api/')) {
                return Services::response()
                    ->setJSON(['status' => 'error', 'message' => 'Tenant context missing'])
                    ->setStatusCode(403);
            }

            return redirect()->to('/login');
        }

        $this->stripUntrustedCompanyId($request);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }

    private function stripUntrustedCompanyId(RequestInterface $request): void
    {
        if ($request->getMethod() === 'GET') {
            return;
        }

        $json = $request->getJSON(true);

        if (is_array($json) && array_key_exists('company_id', $json)) {
            unset($json['company_id']);
            $request->setBody(json_encode($json));
        }

        $post = $request->getPost();

        if (is_array($post) && array_key_exists('company_id', $post)) {
            unset($post['company_id']);
            // POST vars are immutable in CI4; controllers must use tenant context only.
        }
    }
}
