<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PenerimaBantuanModel;
use App\Models\PemberiBantuanModel;

class AuthController extends BaseController
{
    protected $userModel;
    protected $penerimaModel;
    protected $pemberiModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->penerimaModel = new PenerimaBantuanModel();
        $this->pemberiModel = new PemberiBantuanModel();
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
            'role'     => 'required|in_list[donatur,penerima]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $selectedRole = $this->request->getPost('role');

        $user = $this->userModel->getByEmail($email);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        // Check if user role matches selected role
        if ($user['role'] === 'admin') {
            return redirect()->back()->withInput()->with('error', 'Silakan gunakan halaman login admin.');
        }

        if ($user['role'] !== $selectedRole) {
            $roleLabel = $selectedRole === 'donatur' ? 'Donatur' : 'Penerima Bantuan';
            return redirect()->back()->withInput()->with('error', "Akun ini bukan akun {$roleLabel}.");
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        // Check penerima verification status
        if ($user['role'] === 'penerima') {
            $penerima = $this->penerimaModel->where('user_id', $user['id'])->first();
            if ($penerima) {
                $status = $penerima['status_verifikasi'] ?? 'terverifikasi';
                if ($status === 'pending') {
                    return redirect()->back()->withInput()->with('error', 'Akun Anda masih menunggu verifikasi admin. Silakan tunggu konfirmasi.');
                }
                if ($status === 'ditolak') {
                    return redirect()->back()->withInput()->with('error', 'Maaf, pendaftaran Anda ditolak. Silakan hubungi admin untuk informasi lebih lanjut.');
                }
            }
        }

        $sessionData = [
            'user_id'    => $user['id'],
            'user_nama'  => $user['nama'],
            'nama'       => $user['nama'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'isLoggedIn' => true,
        ];

        session()->set($sessionData);

        if ($user['role'] === 'penerima') {
            return redirect()->to('/penerima/dashboard')->with('success', 'Selamat datang, ' . $user['nama']);
        }

        if ($user['role'] === 'donatur') {
            return redirect()->to('/donatur/dashboard')->with('success', 'Selamat datang, ' . $user['nama']);
        }

        return redirect()->to('/')->with('success', 'Selamat datang, ' . $user['nama']);
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('auth/register');
    }

    public function attemptRegister()
    {
        $role = $this->request->getPost('role') ?? 'donatur';

        // Base validation rules
        $rules = [
            'nama'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
            'no_telepon'       => 'required|max_length[20]',
            'alamat'           => 'required|max_length[255]',
            'role'             => 'required|in_list[donatur,penerima]',
        ];

        $messages = [
            'nama' => [
                'required'   => 'Nama harus diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
            ],
            'email' => [
                'required'    => 'Email harus diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email sudah terdaftar.',
            ],
            'password' => [
                'required'   => 'Password harus diisi.',
                'min_length' => 'Password minimal 6 karakter.',
            ],
            'confirm_password' => [
                'required' => 'Konfirmasi password harus diisi.',
                'matches'  => 'Konfirmasi password tidak cocok.',
            ],
            'no_telepon' => [
                'required' => 'No. Telepon harus diisi.',
            ],
            'alamat' => [
                'required' => 'Alamat harus diisi.',
            ],
        ];

        // Add NIK validation for penerima
        if ($role === 'penerima') {
            $rules['nik'] = 'required|exact_length[16]|numeric|is_unique[penerima_bantuan.nik]';
            $messages['nik'] = [
                'required'     => 'NIK harus diisi.',
                'exact_length' => 'NIK harus 16 digit.',
                'numeric'      => 'NIK harus berupa angka.',
                'is_unique'    => 'NIK sudah terdaftar.',
            ];
        }

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // Create user
        $userData = [
            'nama'       => $this->request->getPost('nama'),
            'email'      => $this->request->getPost('email'),
            'password'   => $this->request->getPost('password'),
            'role'       => $role,
            'no_telepon' => $this->request->getPost('no_telepon'),
            'alamat'     => $this->request->getPost('alamat'),
        ];

        $userId = $this->userModel->insert($userData);

        // If penerima, also create penerima_bantuan record
        if ($role === 'penerima' && $userId) {
            $penerimaData = [
                'user_id'            => $userId,
                'nama'               => $this->request->getPost('nama'),
                'nik'                => $this->request->getPost('nik'),
                'alamat'             => $this->request->getPost('alamat'),
                'no_telepon'         => $this->request->getPost('no_telepon'),
                'kebutuhan'          => $this->request->getPost('kebutuhan'),
                'status_verifikasi'  => 'pending', // Needs admin verification
            ];
            $this->penerimaModel->skipValidation(true)->insert($penerimaData);
        }

        // If donatur, also create pemberi_bantuan record
        if ($role === 'donatur' && $userId) {
            $pemberiData = [
                'user_id'        => $userId,
                'nama'           => $this->request->getPost('nama'),
                'email'          => $this->request->getPost('email'),
                'no_telepon'     => $this->request->getPost('no_telepon'),
                'alamat'         => $this->request->getPost('alamat'),
                'status'         => 'terverifikasi', // Auto-verified for donatur
                'total_donasi'   => 0,
                'jumlah_donasi'  => 0,
                'tanggal_daftar' => date('Y-m-d H:i:s'),
            ];
            $this->pemberiModel->skipValidation(true)->insert($pemberiData);
        }

        $db->transComplete();

        if ($db->transStatus()) {
            if ($role === 'penerima') {
                return redirect()->to('/auth/login')->with('success', 'Pendaftaran berhasil! Akun Anda akan diverifikasi oleh admin. Silakan tunggu konfirmasi.');
            }
            return redirect()->to('/auth/login')->with('success', 'Registrasi berhasil. Silakan login.');
        }

        return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login')->with('success', 'Anda telah logout.');
    }

    // Admin Login
    public function loginAdmin()
    {
        if (session()->get('isLoggedIn')) {
            if (session()->get('role') === 'admin') {
                return redirect()->to('/admin/dashboard');
            }
            return redirect()->to('/');
        }
        return view('auth/login_admin');
    }

    public function attemptLoginAdmin()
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
        $user = $this->userModel->getByEmail($email);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        if ($user['role'] !== 'admin') {
            return redirect()->back()->withInput()->with('error', 'Akun ini bukan akun admin.');
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        $sessionData = [
            'user_id'    => $user['id'],
            'nama'       => $user['nama'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'isLoggedIn' => true,
        ];

        session()->set($sessionData);
        return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang, ' . $user['nama']);
    }

    // Penerima Login
    public function loginPenerima()
    {
        if (session()->get('isLoggedIn')) {
            if (session()->get('role') === 'penerima') {
                return redirect()->to('/penerima/dashboard');
            }
            return redirect()->to('/');
        }
        return view('auth/login_penerima');
    }

    public function attemptLoginPenerima()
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
        $user = $this->userModel->getByEmail($email);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        if ($user['role'] !== 'penerima') {
            return redirect()->back()->withInput()->with('error', 'Akun ini bukan akun penerima bantuan.');
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        $sessionData = [
            'user_id'    => $user['id'],
            'nama'       => $user['nama'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'isLoggedIn' => true,
        ];

        session()->set($sessionData);
        return redirect()->to('/penerima/dashboard')->with('success', 'Selamat datang, ' . $user['nama']);
    }
}
