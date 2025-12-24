<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel; 

class User extends Controller
{
    protected $session;

    public function __construct()
    {
        $this->session = \Config\Services::session();
    }

    public function account()
    {
        if (!$this->request->is('post')) {
            return redirect()->to('login');
        }

        if ($this->request->getPost('signup')) {
            return $this->register();
        } elseif ($this->request->getPost('signin')) {
            return $this->login();
        }

        return redirect()->to('login');
    }

   
    private function register()
    {
        $validation = \Config\Services::validation();
        $rules = [
            'name' => 'required',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('register')->withInput()->with('errors', $validation->getErrors());
        }

        $model = new UserModel();

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'admin' 
        ];

        $model->save($data);

        return redirect()->to('login')->with('success', 'Registrasi admin berhasil. Silakan login.');
    }

    private function login()
    {
        $validation = \Config\Services::validation();
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('login')->withInput()->with('errors', $validation->getErrors());
        }

        $model = new UserModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $model->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            $sessData = [
                'isLoggedIn' => true,
                'user_id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
                'foto_profil'=> $user['foto_profil']
            ];

            $this->session->set($sessData);
            $this->session->setFlashdata('login_success', true);

            return redirect()->to('dashboard');
        } else {
            // Login gagal
            return redirect()->to('login')->with('errors', ['login' => 'Email atau password salah.']);
        }
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('login');
    }
}
