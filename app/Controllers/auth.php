<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function __construct()
    {
        helper('form');
        $this->validation = \Config\Services::validation();
        $this->session = session();
    }

    public function register()
    {

        if ($this->request->getPost()) {
            //lakukan validasi untuk data yang di post
            $data = $this->request->getPost();
            $validate = $this->validation->run($data, 'register');
            $errors = $this->validation->getErrors();

            //jika tidak ada errors jalanakan
            if (!$errors) {
                $userModel = new \App\Models\UserModel();

                $user = new \App\Entities\User();

                $user->email = htmlspecialchars($this->request->getPost('email'));
                $user->username = htmlspecialchars($this->request->getPost('username'));
                $user->password = htmlspecialchars($this->request->getPost('password'));

                $user->created_by = 0;
                $user->created_date = date("Y-m-d H:i:s");

                $userModel->save($user);

                $sessData = [
                    'username' => $user->username,
                    'id' => $user->id,
                    'role' => $user->role,
                    'isLoggedIn' => TRUE
                ];

                $this->session->set($sessData);

                return redirect()->to(site_url('home/index'));
            }

            $this->session->setFlashdata('errors', $errors);
        }

        return view('auth/register', [
            'title' => 'Register',
        ]);
    }

    public function login()
    {
        if ($this->request->getPost()) {
            //lakukan validasi untuk data yang di post
            $data = $this->request->getPost();
            $validate = $this->validation->run($data, 'login');
            $errors = $this->validation->getErrors();

            if ($errors) {
                return view('auth/login', [
                    'title' => 'Login'
                ]);
            }

            $userModel = new \App\Models\UserModel();

            $username = htmlspecialchars($this->request->getPost('username'));
            $password = htmlspecialchars($this->request->getPost('password'));

            $user = $userModel->where('username', $username)->first();

            if ($user) {
                $salt = $user->salt;
                if ($user->password !== md5($salt . $password)) {
                    $this->session->setFlashdata('errors', ['Password Salah']);
                } else {
                    $sessData = [
                        'username' => $user->username,
                        'id' => $user->id,
                        'role' => $user->role,
                        'isLoggedIn' => TRUE
                    ];

                    $this->session->set($sessData);

                    return redirect()->to(site_url('home/index'));
                }
            } else {
                $this->session->setFlashdata('errors', ['User Tidak Ditemukan']);
            }
        }
        return view('auth/login', [
            'title' => 'Login'
        ]);
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(site_url('auth/login'));
    }
}
