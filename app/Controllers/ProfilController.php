<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PenerimaBantuanModel;

class ProfilController extends BaseController
{
    protected $userModel;
    protected $penerimaModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->penerimaModel = new PenerimaBantuanModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);
        $role = $user['role'];

        $penerima = null;
        if ($role === 'penerima') {
            $penerima = $this->penerimaModel->where('user_id', $userId)->first();
        }

        $data = [
            'title' => 'Edit Profil - SIGAP',
            'user' => $user,
            'penerima' => $penerima,
        ];

        // Return appropriate view based on role
        if ($role === 'admin') {
            return view('admin/profil', $data);
        } elseif ($role === 'donatur') {
            return view('donatur/profil', $data);
        } else {
            return view('penerima/profil', $data);
        }
    }

    public function update()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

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

        // Update penerima data if role is penerima
        if ($user['role'] === 'penerima') {
            $penerima = $this->penerimaModel->where('user_id', $userId)->first();
            if ($penerima) {
                $this->penerimaModel->update($penerima['id'], [
                    'nama' => $userData['nama'],
                    'no_telepon' => $userData['no_telepon'],
                    'alamat' => $userData['alamat'],
                ]);
            }
        }

        // Update session nama
        session()->set('user_nama', $userData['nama']);
        session()->set('nama', $userData['nama']);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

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

        return redirect()->back()->with('success', 'Password berhasil diperbarui.');
    }

    public function updateFoto()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        $foto = $this->request->getFile('foto');

        if (!$foto || !$foto->isValid()) {
            return redirect()->back()->with('error', 'File foto tidak valid.');
        }

        // Validate file
        $rules = [
            'foto' => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/gif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        // Delete old photo if exists
        if (!empty($user['foto']) && file_exists(FCPATH . 'uploads/profil/' . $user['foto'])) {
            unlink(FCPATH . 'uploads/profil/' . $user['foto']);
        }

        // Generate new filename
        $newName = $userId . '_' . time() . '.' . $foto->getExtension();

        // Move file
        $foto->move(FCPATH . 'uploads/profil', $newName);

        // Update database
        $this->userModel->update($userId, ['foto' => $newName]);

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function deleteFoto()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if (!empty($user['foto']) && file_exists(FCPATH . 'uploads/profil/' . $user['foto'])) {
            unlink(FCPATH . 'uploads/profil/' . $user['foto']);
        }

        $this->userModel->update($userId, ['foto' => null]);

        return redirect()->back()->with('success', 'Foto profil berhasil dihapus.');
    }
}
