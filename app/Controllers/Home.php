<?php

declare(strict_types=1);

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/dashboard');
        }

        return redirect()->to('/login');
    }
}
