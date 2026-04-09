<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Auth extends Controller
{
    public function login()
    {
        // Kalau sudah login, redirect ke dashboard
        if (session()->get('admin')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function prosesLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $db   = \Config\Database::connect();
        $user = $db->table('admin')
                   ->where('username', $username)
                   ->where('password', $password)
                   ->get()
                   ->getRowArray();

        if ($user) {
            session()->set('admin', $user['nama']);
            return redirect()->to('/dashboard');
        } else {
            return redirect()->to('/login?error=1');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}