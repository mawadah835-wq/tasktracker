<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Home extends BaseController
{
    public function index(): RedirectResponse
    {
        // Redirect to dashboard if logged in, otherwise to login
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return redirect()->to('/login');
    }
}
