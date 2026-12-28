<?php

namespace App\Controllers;

class AuthController extends BaseController
{
    public function login()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'password' => 'required|min_length[8]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/')->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = db_connect()->table('users')
            ->where('username', trim((string) $this->request->getPost('username')))
            ->get()->getRowArray();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->to('/')->withInput()->with('login_error', 'Nama pengguna atau kata sandi tidak sesuai.');
        }

        session()->regenerate();
        session()->set([
            'user_id' => (int) $user['id'],
            'username' => $user['username'],
            'full_name' => $user['full_name'],
            'role' => $user['role'],
        ]);

        return redirect()->to('/');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/');
    }
}
