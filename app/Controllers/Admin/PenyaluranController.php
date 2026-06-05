<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PenyaluranModel;
use App\Models\KampanyeModel;
use App\Models\PenerimaBantuanModel;

class PenyaluranController extends BaseController
{
    protected $penyaluranModel;
    protected $kampanyeModel;
    protected $penerimaModel;

    public function __construct()
    {
        $this->penyaluranModel = new PenyaluranModel();
        $this->kampanyeModel = new KampanyeModel();
        $this->penerimaModel = new PenerimaBantuanModel();
    }

    public function index()
    {
        $data = [
            'title'      => 'Kelola Penyaluran - SIGAP',
            'penyaluran' => $this->penyaluranModel->select('penyaluran.*, kampanye.judul as kampanye_judul, penerima_bantuan.nama as penerima_nama')
                ->join('kampanye', 'kampanye.id = penyaluran.kampanye_id')
                ->join('penerima_bantuan', 'penerima_bantuan.id = penyaluran.penerima_id')
                ->orderBy('penyaluran.created_at', 'DESC')
                ->findAll(),
        ];

        return view('admin/penyaluran/index', $data);
    }

    public function create()
    {
        // Kampanye yang bisa disalurkan: aktif ATAU selesai (yang sudah mencapai target)
        // Karena kampanye selesai justru yang perlu disalurkan dananya
        $data = [
            'title'    => 'Tambah Penyaluran - SIGAP',
            'kampanye' => $this->kampanyeModel->whereIn('status', ['aktif', 'selesai'])->findAll(),
            'penerima' => $this->penerimaModel->getVerified(),
        ];

        return view('admin/penyaluran/create', $data);
    }

    public function store()
    {
        $rules = [
            'kampanye_id'        => 'required|integer',
            'penerima_id'        => 'required|integer',
            'jumlah_disalurkan'  => 'required|decimal|greater_than[0]',
            'tanggal_penyaluran' => 'required|valid_date',
            'bukti_penyaluran'   => 'permit_empty|uploaded[bukti_penyaluran]|max_size[bukti_penyaluran,2048]|is_image[bukti_penyaluran]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $kampanyeId = $this->request->getPost('kampanye_id');
        $jumlah = $this->request->getPost('jumlah_disalurkan');

        // Validate amount against available funds
        if (!$this->penyaluranModel->validateAmount($kampanyeId, $jumlah)) {
            return redirect()->back()->withInput()->with('error', 'Jumlah penyaluran melebihi dana yang tersedia.');
        }

        $bukti = $this->request->getFile('bukti_penyaluran');
        $buktiName = null;

        if ($bukti && $bukti->isValid() && !$bukti->hasMoved()) {
            $buktiName = $bukti->getRandomName();
            $bukti->move('uploads/penyaluran', $buktiName);
        }

        $data = [
            'kampanye_id'        => $kampanyeId,
            'penerima_id'        => $this->request->getPost('penerima_id'),
            'jumlah_disalurkan'  => $jumlah,
            'tanggal_penyaluran' => $this->request->getPost('tanggal_penyaluran'),
            'keterangan'         => $this->request->getPost('keterangan'),
            'bukti_penyaluran'   => $buktiName,
            'status'             => 'pending', // Needs admin approval
        ];

        if ($this->penyaluranModel->createWithUpdate($data)) {
            return redirect()->to('/admin/penyaluran')->with('success', 'Penyaluran berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }

    public function getAvailableFunds($kampanyeId)
    {
        $available = $this->penyaluranModel->getAvailableFunds($kampanyeId);
        return $this->response->setJSON(['available' => $available]);
    }

    public function byKampanye($kampanyeId)
    {
        $kampanye = $this->kampanyeModel->find($kampanyeId);

        if (!$kampanye) {
            return redirect()->to('/admin/penyaluran')->with('error', 'Kampanye tidak ditemukan.');
        }

        $data = [
            'title'      => 'Penyaluran - ' . $kampanye['judul'],
            'kampanye'   => $kampanye,
            'penyaluran' => $this->penyaluranModel->getByKampanye($kampanyeId),
        ];

        return view('admin/penyaluran/by_kampanye', $data);
    }

    public function approve($id)
    {
        $penyaluran = $this->penyaluranModel->find($id);

        if (!$penyaluran) {
            return redirect()->to('/admin/penyaluran')->with('error', 'Penyaluran tidak ditemukan.');
        }

        $this->penyaluranModel->update($id, ['status' => 'disetujui']);

        // Update penerima total_bantuan_diterima
        $this->penerimaModel->updateTotalBantuan($penyaluran['penerima_id']);

        return redirect()->to('/admin/penyaluran')->with('success', 'Penyaluran berhasil disetujui.');
    }

    public function reject($id)
    {
        $penyaluran = $this->penyaluranModel->find($id);

        if (!$penyaluran) {
            return redirect()->to('/admin/penyaluran')->with('error', 'Penyaluran tidak ditemukan.');
        }

        $this->penyaluranModel->update($id, ['status' => 'ditolak']);

        return redirect()->to('/admin/penyaluran')->with('success', 'Penyaluran berhasil ditolak.');
    }

    public function delete($id)
    {
        $penyaluran = $this->penyaluranModel->find($id);

        if (!$penyaluran) {
            return redirect()->to('/admin/penyaluran')->with('error', 'Penyaluran tidak ditemukan.');
        }

        // Delete bukti file if exists
        if (!empty($penyaluran['bukti_penyaluran']) && file_exists(FCPATH . 'uploads/penyaluran/' . $penyaluran['bukti_penyaluran'])) {
            unlink(FCPATH . 'uploads/penyaluran/' . $penyaluran['bukti_penyaluran']);
        }

        $this->penyaluranModel->delete($id);

        return redirect()->to('/admin/penyaluran')->with('success', 'Penyaluran berhasil dihapus.');
    }
}
