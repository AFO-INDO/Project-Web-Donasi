<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KampanyeModel;
use App\Models\KategoriModel;

class KampanyeController extends BaseController
{
    protected $kampanyeModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->kampanyeModel = new KampanyeModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Kelola Kampanye - SIGAP',
            'kampanye' => $this->kampanyeModel->select('kampanye.*, kategori_bantuan.nama_kategori')
                ->join('kategori_bantuan', 'kategori_bantuan.id = kampanye.kategori_id')
                ->orderBy('kampanye.created_at', 'DESC')
                ->findAll(),
        ];

        return view('admin/kampanye/index', $data);
    }

    public function create()
    {
        $data = [
            'title'    => 'Tambah Kampanye - SIGAP',
            'kategori' => $this->kategoriModel->getActiveKategori(),
        ];

        return view('admin/kampanye/create', $data);
    }

    public function store()
    {
        $rules = [
            'kategori_id'     => 'required|integer',
            'judul'           => 'required|min_length[5]|max_length[200]',
            'deskripsi'       => 'required',
            'target_dana'     => 'required|decimal',
            'tanggal_mulai'   => 'required|valid_date',
            'tanggal_selesai' => 'required|valid_date',
            'gambar'          => 'permit_empty|uploaded[gambar]|max_size[gambar,2048]|is_image[gambar]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gambar = $this->request->getFile('gambar');
        $gambarName = null;

        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            $gambarName = $gambar->getRandomName();
            $gambar->move('uploads/kampanye', $gambarName);
        }

        $judul = $this->request->getPost('judul');
        $slug = url_title($judul, '-', true);

        $data = [
            'kategori_id'     => $this->request->getPost('kategori_id'),
            'judul'           => $judul,
            'slug'            => $slug,
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'target_dana'     => $this->request->getPost('target_dana'),
            'tanggal_mulai'   => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
            'gambar'          => $gambarName,
            'status'          => 'aktif',
        ];

        if ($this->kampanyeModel->insert($data)) {
            return redirect()->to('/admin/kampanye')->with('success', 'Kampanye berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('errors', $this->kampanyeModel->errors());
    }

    public function edit($id)
    {
        $kampanye = $this->kampanyeModel->find($id);

        if (!$kampanye) {
            return redirect()->to('/admin/kampanye')->with('error', 'Kampanye tidak ditemukan.');
        }

        $data = [
            'title'    => 'Edit Kampanye - SIGAP',
            'kampanye' => $kampanye,
            'kategori' => $this->kategoriModel->getActiveKategori(),
        ];

        return view('admin/kampanye/edit', $data);
    }

    public function update($id)
    {
        $kampanye = $this->kampanyeModel->find($id);

        if (!$kampanye) {
            return redirect()->to('/admin/kampanye')->with('error', 'Kampanye tidak ditemukan.');
        }

        $rules = [
            'kategori_id'     => 'required|integer',
            'judul'           => 'required|min_length[5]|max_length[200]',
            'deskripsi'       => 'required',
            'target_dana'     => 'required|decimal',
            'tanggal_mulai'   => 'required|valid_date',
            'tanggal_selesai' => 'required|valid_date',
            'gambar'          => 'permit_empty|uploaded[gambar]|max_size[gambar,2048]|is_image[gambar]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gambar = $this->request->getFile('gambar');
        $gambarName = $kampanye['gambar'];

        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            // Delete old image
            if ($gambarName && file_exists('uploads/kampanye/' . $gambarName)) {
                unlink('uploads/kampanye/' . $gambarName);
            }
            $gambarName = $gambar->getRandomName();
            $gambar->move('uploads/kampanye', $gambarName);
        }

        $judul = $this->request->getPost('judul');
        $slug = url_title($judul, '-', true);

        $data = [
            'kategori_id'     => $this->request->getPost('kategori_id'),
            'judul'           => $judul,
            'slug'            => $slug,
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'target_dana'     => $this->request->getPost('target_dana'),
            'tanggal_mulai'   => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
            'gambar'          => $gambarName,
            'status'          => $this->request->getPost('status'),
        ];

        if ($this->kampanyeModel->update($id, $data)) {
            return redirect()->to('/admin/kampanye')->with('success', 'Kampanye berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('errors', $this->kampanyeModel->errors());
    }

    public function delete($id)
    {
        $kampanye = $this->kampanyeModel->find($id);

        if (!$kampanye) {
            return redirect()->to('/admin/kampanye')->with('error', 'Kampanye tidak ditemukan.');
        }

        // Delete image if exists
        if ($kampanye['gambar'] && file_exists('uploads/kampanye/' . $kampanye['gambar'])) {
            unlink('uploads/kampanye/' . $kampanye['gambar']);
        }

        if ($this->kampanyeModel->delete($id)) {
            return redirect()->to('/admin/kampanye')->with('success', 'Kampanye berhasil dihapus.');
        }

        return redirect()->to('/admin/kampanye')->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }

    public function show($id)
    {
        $kampanye = $this->kampanyeModel->select('kampanye.*, kategori_bantuan.nama_kategori')
            ->join('kategori_bantuan', 'kategori_bantuan.id = kampanye.kategori_id')
            ->where('kampanye.id', $id)
            ->first();

        if (!$kampanye) {
            return redirect()->to('/admin/kampanye')->with('error', 'Kampanye tidak ditemukan.');
        }

        $data = [
            'title'      => 'Detail Kampanye - SIGAP',
            'kampanye'   => $kampanye,
            'progress'   => $this->kampanyeModel->calculateProgress($kampanye),
            'donorCount' => $this->kampanyeModel->getDonorCount($id),
        ];

        return view('admin/kampanye/show', $data);
    }
}
