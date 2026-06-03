<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    private function adminOnly()
    {
        if(session()->get('role') != 'admin')
        {
            return redirect()->to('/dashboard');
        }
    }

    public function index()
    {
        if(session()->get('role') != 'admin')
        {
            return redirect()->to('/dashboard');
        }

        $data['users'] = $this->userModel->findAll();

        return view('users/index', $data);
    }

    public function store()
    {
        $this->userModel->save([
            'username' => $this->request->getPost('username'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role' => $this->request->getPost('role')
        ]);

        return redirect()->to('/users');
    }

    public function delete($id)
    {
        $this->userModel->delete($id);

        return redirect()->to('/users');
    }
}