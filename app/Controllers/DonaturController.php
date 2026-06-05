<?php

namespace App\Controllers;

use App\Models\TransaksiDonasiModel;
use App\Models\UserModel;

class DonaturController extends BaseController
{
    protected $transaksiModel;
    protected $userModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiDonasiModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if ($user['role'] !== 'donatur') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $donations = $this->transaksiModel->getByUserWithDetails($userId);
        $totalDonasi = $this->transaksiModel->getTotalByUser($userId);
        $totalTransaksi = count($donations);
        $berhasilCount = count(array_filter($donations, fn($d) => $d['status'] === 'berhasil'));

        $data = [
            'title' => 'Dashboard Donatur - SIGAP',
            'user' => $user,
            'donations' => $donations,
            'totalDonasi' => $totalDonasi,
            'totalTransaksi' => $totalTransaksi,
            'berhasilCount' => $berhasilCount,
        ];

        return view('donatur/dashboard', $data);
    }

    public function profil()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if ($user['role'] !== 'donatur') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $data = [
            'title' => 'Edit Profil - SIGAP',
            'user' => $user,
        ];

        return view('donatur/profil', $data);
    }

    public function updateProfil()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if ($user['role'] !== 'donatur') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
            'no_telepon' => 'permit_empty|min_length[10]|max_length[15]',
            'alamat' => 'permit_empty|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userData = [
            'nama' => $this->request->getPost('nama'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'alamat' => $this->request->getPost('alamat'),
        ];

        $this->userModel->update($userId, $userData);

        session()->set('user_nama', $userData['nama']);
        session()->set('nama', $userData['nama']);

        return redirect()->to('/donatur/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if ($user['role'] !== 'donatur') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'password_lama' => 'required',
            'password_baru' => 'required|min_length[6]',
            'konfirmasi_password' => 'required|matches[password_baru]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (!password_verify($this->request->getPost('password_lama'), $user['password'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        }

        $this->userModel->update($userId, [
            'password' => $this->request->getPost('password_baru'),
        ]);

        return redirect()->to('/donatur/profil')->with('success', 'Password berhasil diperbarui.');
    }

    public function updateFoto()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if ($user['role'] !== 'donatur') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $foto = $this->request->getFile('foto');

        if (!$foto || !$foto->isValid()) {
            return redirect()->back()->with('error', 'File foto tidak valid.');
        }

        $rules = [
            'foto' => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/gif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'File harus berupa gambar (JPG, PNG, GIF) maksimal 2MB.');
        }

        if (!empty($user['foto']) && file_exists(FCPATH . 'uploads/profil/' . $user['foto'])) {
            unlink(FCPATH . 'uploads/profil/' . $user['foto']);
        }

        $newName = $userId . '_' . time() . '.' . $foto->getExtension();
        $foto->move(FCPATH . 'uploads/profil', $newName);

        $this->userModel->update($userId, ['foto' => $newName]);

        return redirect()->to('/donatur/profil')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function deleteFoto()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if ($user['role'] !== 'donatur') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        if (!empty($user['foto']) && file_exists(FCPATH . 'uploads/profil/' . $user['foto'])) {
            unlink(FCPATH . 'uploads/profil/' . $user['foto']);
        }

        $this->userModel->update($userId, ['foto' => null]);

        return redirect()->to('/donatur/profil')->with('success', 'Foto profil berhasil dihapus.');
    }

    public function invoice($kode)
    {
        $userId = session()->get('user_id');
        $transaksi = $this->transaksiModel->getDetailByKode($kode);

        if (!$transaksi || $transaksi['user_id'] != $userId) {
            return redirect()->to('/donatur/dashboard')->with('error', 'Invoice tidak ditemukan.');
        }

        $data = [
            'title' => 'Invoice ' . $kode . ' - SIGAP',
            'transaksi' => $transaksi,
        ];

        return view('donatur/invoice', $data);
    }

    public function printInvoice($kode)
    {
        $userId = session()->get('user_id');
        $transaksi = $this->transaksiModel->getDetailByKode($kode);

        if (!$transaksi || $transaksi['user_id'] != $userId) {
            return redirect()->to('/donatur/dashboard')->with('error', 'Invoice tidak ditemukan.');
        }

        $data = [
            'title' => 'Invoice ' . $kode,
            'transaksi' => $transaksi,
        ];

        return view('donatur/invoice_print', $data);
    }
}
