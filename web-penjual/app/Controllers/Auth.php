<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Auth extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // 1. HALAMAN LOGIN
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    // 2. PROSES VERIFIKASI LOGIN
    public function loginProcess()
    {
        $username = trim($this->request->getPost('username'));
        $password = $this->request->getPost('password');

        $user = $this->db->table('users')->where('username', $username)->get()->getRow();

        if ($user) {
            // Menggunakan password_verify murni karena hash dibuat langsung oleh PHP
            if (password_verify($password, trim($user->password))) {
                
                session()->set([
                    'id_user'   => $user->id,
                    'username'  => $user->username,
                    'nama'      => $user->nama,
                    'logged_in' => true
                ]);

                return redirect()->to('/dashboard');
            } else {
                session()->setFlashdata('error', 'Password yang Anda masukkan salah!');
                return redirect()->back();
            }
        } else {
            session()->setFlashdata('error', 'Username tidak terdaftar!');
            return redirect()->back();
        }
    }

    // 3. HALAMAN REGISTER
    public function register()
    {
        return view('auth/register');
    }

    // 4. PROSES PENDAFTARAN & ENKRIPSI OTOMATIS
    public function registerProcess()
    {
        $nama     = $this->request->getPost('nama');
        $username = trim($this->request->getPost('username'));
        $password = $this->request->getPost('password');

        // Cek dulu apakah username kembar di SQLite
        $cekUser = $this->db->table('users')->where('username', $username)->get()->getRow();
        if ($cekUser) {
            session()->setFlashdata('error', 'Username sudah dipakai orang lain!');
            return redirect()->back();
        }

        // DISINI KUNCINYA: Enkripsi Bcrypt otomatis oleh PHP server
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // Simpan data bersih ke database
        $this->db->table('users')->insert([
            'nama'     => $nama,
            'username' => $username,
            'password' => $passwordHash
        ]);

        session()->setFlashdata('sukses', 'Akun berhasil dibuat! Silakan login.');
        return redirect()->to('/auth');
    }

    // 5. PROSES LOGOUT
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth');
    }
}
