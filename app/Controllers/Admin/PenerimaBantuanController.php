<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PenerimaBantuanModel;
use App\Models\UserModel;

class PenerimaBantuanController extends BaseController
{
    protected $penerimaModel;
    protected $userModel;

    public function __construct()
    {
        $this->penerimaModel = new PenerimaBantuanModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Kelola Penerima Bantuan - SIGAP',
            'penerima' => $this->penerimaModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/penerima/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Penerima Bantuan - SIGAP',
        ];

        return view('admin/penerima/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama'   => 'required|min_length[3]|max_length[100]',
            'nik'    => 'required|exact_length[16]|is_unique[penerima_bantuan.nik]',
            'alamat' => 'required',
        ];

        $messages = [
            'nik' => [
                'exact_length' => 'NIK harus 16 digit.',
                'is_unique'    => 'NIK sudah terdaftar.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'              => $this->request->getPost('nama'),
            'nik'               => $this->request->getPost('nik'),
            'no_telepon'        => $this->request->getPost('no_telepon'),
            'alamat'            => $this->request->getPost('alamat'),
            'kebutuhan'         => $this->request->getPost('kebutuhan'),
            'status_verifikasi' => 'pending',
        ];

        if ($this->penerimaModel->insert($data)) {
            return redirect()->to('/admin/penerima')->with('success', 'Penerima bantuan berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('errors', $this->penerimaModel->errors());
    }

    public function edit($id)
    {
        $penerima = $this->penerimaModel->find($id);

        if (!$penerima) {
            return redirect()->to('/admin/penerima')->with('error', 'Penerima bantuan tidak ditemukan.');
        }

        $data = [
            'title'    => 'Edit Penerima Bantuan - SIGAP',
            'penerima' => $penerima,
        ];

        return view('admin/penerima/edit', $data);
    }

    public function update($id)
    {
        $penerima = $this->penerimaModel->find($id);

        if (!$penerima) {
            return redirect()->to('/admin/penerima')->with('error', 'Penerima bantuan tidak ditemukan.');
        }

        $rules = [
            'nama'   => 'required|min_length[3]|max_length[100]',
            'nik'    => "required|exact_length[16]|is_unique[penerima_bantuan.nik,id,{$id}]",
            'alamat' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'       => $this->request->getPost('nama'),
            'nik'        => $this->request->getPost('nik'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'alamat'     => $this->request->getPost('alamat'),
            'kebutuhan'  => $this->request->getPost('kebutuhan'),
        ];

        if ($this->penerimaModel->update($id, $data)) {
            return redirect()->to('/admin/penerima')->with('success', 'Penerima bantuan berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('errors', $this->penerimaModel->errors());
    }

    public function delete($id)
    {
        $penerima = $this->penerimaModel->find($id);

        if (!$penerima) {
            return redirect()->to('/admin/penerima')->with('error', 'Penerima bantuan tidak ditemukan.');
        }

        if ($this->penerimaModel->delete($id)) {
            return redirect()->to('/admin/penerima')->with('success', 'Penerima bantuan berhasil dihapus.');
        }

        return redirect()->to('/admin/penerima')->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }

    public function verify($id)
    {
        $penerima = $this->penerimaModel->find($id);

        if (!$penerima) {
            return redirect()->to('/admin/penerima')->with('error', 'Penerima bantuan tidak ditemukan.');
        }

        // Check if penerima already has a user account (registered via form)
        if (!empty($penerima['user_id'])) {
            // Already has user account, just verify
            if ($this->penerimaModel->verify($id)) {
                return redirect()->to('/admin/penerima')->with('success', 'Penerima bantuan berhasil diverifikasi.');
            }
            return redirect()->to('/admin/penerima')->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }

        // Create user account for penerima (added by admin without registration)
        $email = strtolower(str_replace(' ', '.', $penerima['nama'])) . '_' . time() . '@penerima.sigap.id';

        $userData = [
            'nama'       => $penerima['nama'],
            'email'      => $email,
            'password'   => 'penerima123', // Will be hashed by model
            'no_telepon' => $penerima['no_telepon'],
            'alamat'     => $penerima['alamat'],
            'role'       => 'penerima',
        ];

        $userId = $this->userModel->insert($userData);

        if ($userId) {
            // Link user to penerima
            $this->penerimaModel->update($id, ['user_id' => $userId]);

            if ($this->penerimaModel->verify($id)) {
                return redirect()->to('/admin/penerima')->with('success', 'Penerima bantuan berhasil diverifikasi. Akun login: ' . $email . ' / penerima123');
            }
        }

        return redirect()->to('/admin/penerima')->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }

    public function reject($id)
    {
        $penerima = $this->penerimaModel->find($id);

        if (!$penerima) {
            return redirect()->to('/admin/penerima')->with('error', 'Penerima bantuan tidak ditemukan.');
        }

        if ($this->penerimaModel->reject($id)) {
            return redirect()->to('/admin/penerima')->with('success', 'Penerima bantuan ditolak.');
        }

        return redirect()->to('/admin/penerima')->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }
}
