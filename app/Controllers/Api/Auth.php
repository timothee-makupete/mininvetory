<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Services\AuthService;
use Config\Services;

class Auth extends BaseController
{
    private AuthService $auth;

    private UserModel $users;

    public function __construct()
    {
        $this->auth  = service('auth');
        $this->users = model(UserModel::class);
    }

    public function register()
    {
        $validation = Services::validation();
        $rules      = config('Validation')->register;

        $input = $this->requestData();

        if (! $validation->setRules($rules)->run($input)) {
            return $this->jsonError('Validation failed', 422, $validation->getErrors());
        }

        $data = [
            'name'       => $input['name'] ?? '',
            'email'      => $input['email'] ?? '',
            'password'   => $input['password'] ?? '',
            'company_id' => (int) ($input['company_id'] ?? 0),
        ];

        $result = $this->auth->register($data);

        return $this->jsonSuccess([
            'user'  => $result['user'],
            'token' => $result['token'],
        ], 'Registration successful', 201);
    }

    public function login()
    {
        $validation = Services::validation();
        $rules      = config('Validation')->login;

        $input = $this->requestData();

        if (! $validation->setRules($rules)->run($input)) {
            return $this->jsonError('Validation failed', 422, $validation->getErrors());
        }

        $result = $this->auth->login(
            (string) ($input['email'] ?? ''),
            (string) ($input['password'] ?? ''),
        );

        if ($result === null) {
            return $this->jsonError('Invalid email or password', 401);
        }

        return $this->jsonSuccess([
            'user'  => $result['user'],
            'token' => $result['token'],
        ], 'Login successful');
    }

    public function logout()
    {
        $this->auth->logout();

        return $this->jsonSuccess(null, 'Logged out successfully');
    }

    public function profile()
    {
        $tenant = service('tenant');
        $user   = $this->users->findWithCompany($tenant->getUserId());

        if ($user === null) {
            return $this->jsonError('User not found', 404);
        }

        unset($user['password']);

        return $this->jsonSuccess(['user' => $user]);
    }
}
