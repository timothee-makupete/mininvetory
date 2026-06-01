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

        if (! $validation->setRules($rules)->run($this->request->getJSON(true) ?? $this->request->getPost())) {
            return $this->jsonError('Validation failed', 422, $validation->getErrors());
        }

        $data = [
            'name'       => $this->request->getVar('name'),
            'email'      => $this->request->getVar('email'),
            'password'   => $this->request->getVar('password'),
            'company_id' => (int) $this->request->getVar('company_id'),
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

        if (! $validation->setRules($rules)->run($this->request->getJSON(true) ?? $this->request->getPost())) {
            return $this->jsonError('Validation failed', 422, $validation->getErrors());
        }

        $result = $this->auth->login(
            (string) $this->request->getVar('email'),
            (string) $this->request->getVar('password'),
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
