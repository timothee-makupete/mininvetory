<?php

declare(strict_types=1);

namespace App\Filters;

use App\Models\UserModel;
use App\Services\TenantContext;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $tenant = service('tenant');
        $session = session();

        if ($session->get('is_logged_in')) {
            $tenant->setUser(
                (int) $session->get('user_id'),
                (int) $session->get('company_id'),
                (string) $session->get('email'),
                (string) $session->get('user_name'),
            );

            return null;
        }

        $token = $this->extractBearerToken($request);

        if ($token !== null) {
            try {
                $payload = service('jwt')->decodeToken($token);
                $userModel = model(UserModel::class);
                $user = $userModel->find($payload['user_id']);

                if ($user === null || (int) $user['company_id'] !== $payload['company_id']) {
                    return $this->unauthorized($request);
                }

                $tenant->setUser(
                    (int) $user['id'],
                    (int) $user['company_id'],
                    $user['email'],
                    $user['name'],
                );

                return null;
            } catch (\Throwable) {
                return $this->unauthorized($request);
            }
        }

        return $this->unauthorized($request);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }

    private function extractBearerToken(RequestInterface $request): ?string
    {
        $header = $request->getHeaderLine('Authorization');

        if ($header !== '' && preg_match('/Bearer\s+(\S+)/i', $header, $matches)) {
            return $matches[1];
        }

        return null;
    }

    private function unauthorized(RequestInterface $request): ResponseInterface
    {
        if ($this->isApiRequest($request)) {
            return Services::response()
                ->setJSON(['status' => 'error', 'message' => 'Unauthorized'])
                ->setStatusCode(401);
        }

        return redirect()->to('/login')->with('error', 'Please log in to continue.');
    }

    private function isApiRequest(RequestInterface $request): bool
    {
        $path = trim($request->getUri()->getPath(), '/');

        return $path === 'api' || str_starts_with($path, 'api/');
    }
}
