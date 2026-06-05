<?php

namespace App\Controllers;

use App\Models\KampanyeModel;
use App\Models\KategoriModel;

class HomeController extends BaseController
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
        $kampanye = $this->kampanyeModel->getActiveKampanye();

        // Add progress to each kampanye
        foreach ($kampanye as &$k) {
            $k['progress'] = $this->kampanyeModel->calculateProgress($k);
            $k['donor_count'] = $this->kampanyeModel->getDonorCount($k['id']);
        }

        $data = [
            'title'    => 'SIGAP - Sistem Informasi Galang Bantuan Padang',
            'kampanye' => $kampanye,
            'kategori' => $this->kategoriModel->getActiveKategori(),
        ];

        return view('home/index', $data);
    }

    public function kampanye($slug = null)
    {
        if ($slug === null) {
            // List all active campaigns
            $kampanye = $this->kampanyeModel->getActiveKampanye();

            foreach ($kampanye as &$k) {
                $k['progress'] = $this->kampanyeModel->calculateProgress($k);
                $k['donor_count'] = $this->kampanyeModel->getDonorCount($k['id']);
            }

            $data = [
                'title'    => 'Daftar Kampanye - SIGAP',
                'kampanye' => $kampanye,
                'kategori' => $this->kategoriModel->getActiveKategori(),
            ];

            return view('home/kampanye_list', $data);
        }

        // Show single campaign
        $kampanye = $this->kampanyeModel->getBySlug($slug);

        if (!$kampanye) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kampanye tidak ditemukan.');
        }

        $kampanye['progress'] = $this->kampanyeModel->calculateProgress($kampanye);
        $kampanye['donor_count'] = $this->kampanyeModel->getDonorCount($kampanye['id']);

        // Get donations for this campaign
        $transaksiModel = new \App\Models\TransaksiDonasiModel();
        $donasi = $transaksiModel->getByKampanye($kampanye['id']);

        // Get penyaluran for this campaign
        $penyaluranModel = new \App\Models\PenyaluranModel();
        $penyaluran = $penyaluranModel->getByKampanye($kampanye['id']);

        $data = [
            'title'      => $kampanye['judul'] . ' - SIGAP',
            'kampanye'   => $kampanye,
            'donasi'     => $donasi,
            'penyaluran' => $penyaluran,
        ];

        return view('home/kampanye_detail', $data);
    }

    public function kategori($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        $kampanye = $this->kampanyeModel->where('kategori_id', $id)
            ->where('status', 'aktif')
            ->findAll();

        foreach ($kampanye as &$k) {
            $k['progress'] = $this->kampanyeModel->calculateProgress($k);
            $k['donor_count'] = $this->kampanyeModel->getDonorCount($k['id']);
        }

        $data = [
            'title'    => 'Kategori: ' . $kategori['nama_kategori'] . ' - SIGAP',
            'kategori' => $kategori,
            'kampanye' => $kampanye,
        ];

        return view('home/kategori', $data);
    }
}
