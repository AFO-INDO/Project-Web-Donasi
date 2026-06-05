<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfilController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        $data = [
            'title' => 'Edit Profil Admin',
            'user' => $user,
        ];

        return view('admin/profil', $data);
    }

    public function update()
    {
        $userId = session()->get('user_id');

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

        return redirect()->to('/admin/profil')->with('success', 'Profil berhasil diperbarui.');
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

        return redirect()->to('/admin/profil')->with('success', 'Password berhasil diperbarui.');
    }

    public function updateFoto()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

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

        return redirect()->to('/admin/profil')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function deleteFoto()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if (!empty($user['foto']) && file_exists(FCPATH . 'uploads/profil/' . $user['foto'])) {
            unlink(FCPATH . 'uploads/profil/' . $user['foto']);
        }

        $this->userModel->update($userId, ['foto' => null]);

        return redirect()->to('/admin/profil')->with('success', 'Foto profil berhasil dihapus.');
    }
}
