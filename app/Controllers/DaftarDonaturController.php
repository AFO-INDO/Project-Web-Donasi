<?php

namespace App\Controllers;

use App\Models\PemberiBantuanModel;

class DaftarDonaturController extends BaseController
{
    protected $pemberiModel;

    public function __construct()
    {
        $this->pemberiModel = new PemberiBantuanModel();
    }

    public function index()
    {
        return view('daftar_donatur/index');
    }

    public function store()
    {
        $rules = [
            'nama'       => 'required|min_length[3]|max_length[100]',
            'email'      => 'required|valid_email|is_unique[pemberi_bantuan.email]',
            'no_telepon' => 'required|max_length[20]',
        ];

        $messages = [
            'nama' => [
                'required'   => 'Nama harus diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
            ],
            'email' => [
                'required'    => 'Email harus diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email sudah terdaftar sebagai pemberi bantuan.',
            ],
            'no_telepon' => [
                'required' => 'No. telepon harus diisi.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'           => $this->request->getPost('nama'),
            'email'          => $this->request->getPost('email'),
            'no_telepon'     => $this->request->getPost('no_telepon'),
            'alamat'         => $this->request->getPost('alamat'),
            'pekerjaan'      => $this->request->getPost('pekerjaan'),
            'status'         => 'pending',
            'tanggal_daftar' => date('Y-m-d H:i:s'),
        ];

        if ($this->pemberiModel->insert($data)) {
            return redirect()->to('/daftar-donatur/sukses');
        }

        return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }

    public function sukses()
    {
        return view('daftar_donatur/sukses');
    }
}
