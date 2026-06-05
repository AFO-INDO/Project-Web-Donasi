<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PemberiBantuanModel;
use App\Models\UserModel;

class PemberiBantuanController extends BaseController
{
    protected $pemberiModel;
    protected $userModel;

    public function __construct()
    {
        $this->pemberiModel = new PemberiBantuanModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Kelola Pemberi Bantuan',
            'pemberi' => $this->pemberiModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/pemberi/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Pemberi Bantuan',
        ];

        return view('admin/pemberi/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama'       => 'required|min_length[3]|max_length[100]',
            'email'      => 'required|valid_email|is_unique[pemberi_bantuan.email]',
            'no_telepon' => 'permit_empty|max_length[20]',
            'pekerjaan'  => 'permit_empty|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'           => $this->request->getPost('nama'),
            'email'          => $this->request->getPost('email'),
            'no_telepon'     => $this->request->getPost('no_telepon'),
            'alamat'         => $this->request->getPost('alamat'),
            'pekerjaan'      => $this->request->getPost('pekerjaan'),
            'status'         => $this->request->getPost('status') ?? 'pending',
            'tanggal_daftar' => date('Y-m-d H:i:s'),
        ];

        if ($this->pemberiModel->insert($data)) {
            return redirect()->to('/admin/pemberi')->with('success', 'Pemberi bantuan berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan pemberi bantuan.');
    }

    public function edit($id)
    {
        $pemberi = $this->pemberiModel->find($id);

        if (!$pemberi) {
            return redirect()->to('/admin/pemberi')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title'   => 'Edit Pemberi Bantuan',
            'pemberi' => $pemberi,
        ];

        return view('admin/pemberi/edit', $data);
    }

    public function update($id)
    {
        $pemberi = $this->pemberiModel->find($id);

        if (!$pemberi) {
            return redirect()->to('/admin/pemberi')->with('error', 'Data tidak ditemukan.');
        }

        $rules = [
            'nama'       => 'required|min_length[3]|max_length[100]',
            'email'      => "required|valid_email|is_unique[pemberi_bantuan.email,id,{$id}]",
            'no_telepon' => 'permit_empty|max_length[20]',
            'pekerjaan'  => 'permit_empty|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'       => $this->request->getPost('nama'),
            'email'      => $this->request->getPost('email'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'alamat'     => $this->request->getPost('alamat'),
            'pekerjaan'  => $this->request->getPost('pekerjaan'),
            'status'     => $this->request->getPost('status'),
        ];

        if ($this->pemberiModel->update($id, $data)) {
            return redirect()->to('/admin/pemberi')->with('success', 'Pemberi bantuan berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui pemberi bantuan.');
    }

    public function delete($id)
    {
        $pemberi = $this->pemberiModel->find($id);

        if (!$pemberi) {
            return redirect()->to('/admin/pemberi')->with('error', 'Data tidak ditemukan.');
        }

        // Check if pemberi has donations
        if ($pemberi['jumlah_donasi'] > 0) {
            return redirect()->to('/admin/pemberi')->with('error', 'Tidak dapat menghapus pemberi bantuan yang sudah memiliki riwayat donasi.');
        }

        if ($this->pemberiModel->delete($id)) {
            return redirect()->to('/admin/pemberi')->with('success', 'Pemberi bantuan berhasil dihapus.');
        }

        return redirect()->to('/admin/pemberi')->with('error', 'Gagal menghapus pemberi bantuan.');
    }

    public function verify($id)
    {
        $pemberi = $this->pemberiModel->find($id);

        if (!$pemberi) {
            return redirect()->to('/admin/pemberi')->with('error', 'Data tidak ditemukan.');
        }

        if ($this->pemberiModel->update($id, ['status' => 'terverifikasi'])) {
            // Create user account if not exists
            if (!$pemberi['user_id']) {
                $existingUser = $this->userModel->getByEmail($pemberi['email']);
                if (!$existingUser) {
                    $userData = [
                        'nama'       => $pemberi['nama'],
                        'email'      => $pemberi['email'],
                        'password'   => 'donatur123', // Default password
                        'role'       => 'donatur',
                        'no_telepon' => $pemberi['no_telepon'],
                        'alamat'     => $pemberi['alamat'],
                    ];
                    $userId = $this->userModel->insert($userData);
                    $this->pemberiModel->update($id, ['user_id' => $userId]);
                }
            }
            return redirect()->to('/admin/pemberi')->with('success', 'Pemberi bantuan berhasil diverifikasi. Akun login telah dibuat dengan password default: donatur123');
        }

        return redirect()->to('/admin/pemberi')->with('error', 'Gagal memverifikasi pemberi bantuan.');
    }

    public function reject($id)
    {
        $pemberi = $this->pemberiModel->find($id);

        if (!$pemberi) {
            return redirect()->to('/admin/pemberi')->with('error', 'Data tidak ditemukan.');
        }

        if ($this->pemberiModel->update($id, ['status' => 'ditolak'])) {
            return redirect()->to('/admin/pemberi')->with('success', 'Pemberi bantuan ditolak.');
        }

        return redirect()->to('/admin/pemberi')->with('error', 'Gagal menolak pemberi bantuan.');
    }
}
