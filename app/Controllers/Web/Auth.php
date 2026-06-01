<?php

declare(strict_types=1);

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\CompanyModel;
use App\Services\AuthService;
use Config\Services;

class Auth extends BaseController
{
    private AuthService $auth;

    private CompanyModel $companies;

    public function __construct()
    {
        $this->auth      = service('auth');
        $this->companies = model(CompanyModel::class);
    }

    public function login()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', ['title' => 'Sign in — Mini Inventory']);
    }

    public function attemptLogin()
    {
        $validation = Services::validation();

        if (! $validation->setRules(config('Validation')->login)->run($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $result = $this->auth->login(
            (string) $this->request->getPost('email'),
            (string) $this->request->getPost('password'),
        );

        if ($result === null) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }

        return redirect()->to('/dashboard')->with('success', 'Welcome back!');
    }

    public function register()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/dashboard');
        }

        $companies = $this->companies->orderBy('company_name', 'ASC')->findAll();

        return view('auth/register', [
            'title'     => 'Register — Mini Inventory',
            'companies' => $companies,
        ]);
    }

    public function attemptRegister()
    {
        $validation = Services::validation();

        if (! $validation->setRules(config('Validation')->register)->run($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $this->auth->register([
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'password'   => $this->request->getPost('password'),
            'company_id' => (int) $this->request->getPost('company_id'),
        ]);

        return redirect()->to('/dashboard')->with('success', 'Registration successful!');
    }

    public function logout()
    {
        $this->auth->logout();

        return redirect()->to('/login')->with('success', 'You have been logged out.');
    }
}
