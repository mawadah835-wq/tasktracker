<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\CategoryModel;
use App\Models\StatusModel;

class AuthController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->attemptLogin($email, $password);

        if ($user) {
            session()->set([
                'user_id'   => $user['id'],
                'user_name' => $user['name'],
                'user_email'=> $user['email'],
                'logged_in' => true,
            ]);

            return redirect()->to('/dashboard')->with('success', 'Selamat datang, ' . $user['name'] . '!');
        }

        return redirect()->back()->withInput()->with('error', 'Email atau password salah');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function attemptRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama harus diisi',
                'min_length' => 'Nama minimal 3 karakter',
            ],
            'email' => [
                'required'    => 'Email harus diisi',
                'valid_email' => 'Format email tidak valid',
                'is_unique'   => 'Email sudah terdaftar',
            ],
            'password' => [
                'required'   => 'Password harus diisi',
                'min_length' => 'Password minimal 6 karakter',
            ],
            'confirm_password' => [
                'required' => 'Konfirmasi password harus diisi',
                'matches'  => 'Konfirmasi password tidak cocok',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId = $this->userModel->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
        ]);

        if ($userId) {
            // Create default categories
            $categoryModel = new CategoryModel();
            $defaultCategories = [
                ['user_id' => $userId, 'name' => 'Pekerjaan', 'color' => '#3B82F6'],
                ['user_id' => $userId, 'name' => 'Pribadi', 'color' => '#10B981'],
                ['user_id' => $userId, 'name' => 'Belajar', 'color' => '#F59E0B'],
            ];

            foreach ($defaultCategories as $cat) {
                $categoryModel->insert($cat);
            }

            // Create default statuses
            $statusModel = new StatusModel();
            $statusModel->createDefaultStatuses($userId);

            return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal melakukan registrasi');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout');
    }
}

