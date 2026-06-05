<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;

class KategoriController extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Kelola Kategori Bantuan - SIGAP',
            'kategori' => $this->kategoriModel->findAll(),
        ];

        return view('admin/kategori/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Kategori Bantuan - SIGAP',
        ];

        return view('admin/kategori/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_kategori' => 'required|min_length[3]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'icon'          => $this->request->getPost('icon'),
            'is_active'     => $this->request->getPost('is_active') ?? 1,
        ];

        if ($this->kategoriModel->insert($data)) {
            return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }

    public function edit($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $data = [
            'title'    => 'Edit Kategori Bantuan - SIGAP',
            'kategori' => $kategori,
        ];

        return view('admin/kategori/edit', $data);
    }

    public function update($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'nama_kategori' => 'required|min_length[3]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'icon'          => $this->request->getPost('icon'),
            'is_active'     => $this->request->getPost('is_active') ?? 1,
        ];

        if ($this->kategoriModel->update($id, $data)) {
            return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }

    public function delete($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        if ($this->kategoriModel->hasKampanye($id)) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori tidak dapat dihapus karena masih memiliki kampanye terkait.');
        }

        if ($this->kategoriModel->delete($id)) {
            return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil dihapus.');
        }

        return redirect()->to('/admin/kategori')->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }
}
