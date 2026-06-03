<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function processLogin()
    {
        $session = session();

        $model = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model->where('username', $username)->first();

        if ($user) {

            if (password_verify($password, $user['password'])) {

                $session->set([
                    'logged_in' => true,
                    'user_id'   => $user['id'],
                    'username'  => $user['username'],
                    'role'      => $user['role']
                ]);

                return redirect()->to('/dashboard');

            } else {

                return redirect()->back()->with('error', 'Password salah');

            }

        } else {

            return redirect()->back()->with('error', 'Username tidak ditemukan');

        }
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}