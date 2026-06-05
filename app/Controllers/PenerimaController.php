<?php

namespace App\Controllers;

use App\Models\PenyaluranModel;
use App\Models\PenerimaBantuanModel;
use App\Models\TransaksiDonasiModel;
use App\Models\UserModel;

class PenerimaController extends BaseController
{
    protected $penyaluranModel;
    protected $penerimaModel;
    protected $transaksiModel;
    protected $userModel;

    public function __construct()
    {
        $this->penyaluranModel = new PenyaluranModel();
        $this->penerimaModel = new PenerimaBantuanModel();
        $this->transaksiModel = new TransaksiDonasiModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if ($user['role'] !== 'penerima') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        // Get penerima data linked to this user
        $penerima = $this->penerimaModel->where('user_id', $userId)->first();

        // Get all penyaluran for this penerima with donatur info
        $penyaluranList = [];
        $pendingList = [];
        $totalBantuan = 0;

        if ($penerima) {
            $penyaluranList = $this->getPenyaluranWithDonatur($penerima['id']);
            $pendingList = $this->getPendingPenyaluran($penerima['id']);
            $totalBantuan = $penerima['total_bantuan_diterima'] ?? 0;
        }

        $data = [
            'title' => 'Dashboard Penerima - SIGAP',
            'user' => $user,
            'penerima' => $penerima,
            'penyaluranList' => $penyaluranList,
            'pendingList' => $pendingList,
            'totalBantuan' => $totalBantuan,
        ];

        return view('penerima/dashboard', $data);
    }

    public function profil()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if ($user['role'] !== 'penerima') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $penerima = $this->penerimaModel->where('user_id', $userId)->first();

        $data = [
            'title' => 'Edit Profil - SIGAP',
            'user' => $user,
            'penerima' => $penerima,
        ];

        return view('penerima/profil', $data);
    }

    public function updateProfil()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if ($user['role'] !== 'penerima') {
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

        // Update user data
        $userData = [
            'nama' => $this->request->getPost('nama'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'alamat' => $this->request->getPost('alamat'),
        ];

        $this->userModel->update($userId, $userData);

        // Update penerima data if exists
        $penerima = $this->penerimaModel->where('user_id', $userId)->first();
        if ($penerima) {
            $penerimaData = [
                'nama' => $this->request->getPost('nama'),
                'no_telepon' => $this->request->getPost('no_telepon'),
                'alamat' => $this->request->getPost('alamat'),
            ];
            $this->penerimaModel->update($penerima['id'], $penerimaData);
        }

        return redirect()->to('/penerima/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if ($user['role'] !== 'penerima') {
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

        // Verify old password
        if (!password_verify($this->request->getPost('password_lama'), $user['password'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        }

        // Update password
        $this->userModel->update($userId, [
            'password' => password_hash($this->request->getPost('password_baru'), PASSWORD_BCRYPT),
        ]);

        return redirect()->to('/penerima/profil')->with('success', 'Password berhasil diperbarui.');
    }

    public function updateFoto()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if ($user['role'] !== 'penerima') {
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

        // Delete old photo
        if (!empty($user['foto']) && file_exists(FCPATH . 'uploads/profil/' . $user['foto'])) {
            unlink(FCPATH . 'uploads/profil/' . $user['foto']);
        }

        $newName = $userId . '_' . time() . '.' . $foto->getExtension();
        $foto->move(FCPATH . 'uploads/profil', $newName);

        $this->userModel->update($userId, ['foto' => $newName]);

        return redirect()->to('/penerima/profil')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function deleteFoto()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if ($user['role'] !== 'penerima') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        if (!empty($user['foto']) && file_exists(FCPATH . 'uploads/profil/' . $user['foto'])) {
            unlink(FCPATH . 'uploads/profil/' . $user['foto']);
        }

        $this->userModel->update($userId, ['foto' => null]);

        return redirect()->to('/penerima/profil')->with('success', 'Foto profil berhasil dihapus.');
    }

    public function bantuan()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if ($user['role'] !== 'penerima') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $penerima = $this->penerimaModel->where('user_id', $userId)->first();

        $penyaluranList = [];
        $pendingList = [];
        $totalBantuan = 0;

        if ($penerima) {
            $penyaluranList = $this->getPenyaluranWithDonatur($penerima['id']);
            $pendingList = $this->getPendingPenyaluran($penerima['id']);
            $totalBantuan = $penerima['total_bantuan_diterima'] ?? 0;
        }

        $data = [
            'title' => 'Bantuan Masuk - SIGAP',
            'user' => $user,
            'penerima' => $penerima,
            'penyaluranList' => $penyaluranList,
            'pendingList' => $pendingList,
            'totalBantuan' => $totalBantuan,
        ];

        return view('penerima/bantuan', $data);
    }

    private function getPenyaluranWithDonatur(int $penerimaId): array
    {
        $db = \Config\Database::connect();

        // Get penyaluran with kampanye info - approved ones (including NULL status for old data)
        $query = $db->query("
            SELECT 
                p.*,
                k.judul as kampanye_judul,
                k.gambar as kampanye_gambar
            FROM penyaluran p
            JOIN kampanye k ON k.id = p.kampanye_id
            WHERE p.penerima_id = ?
            AND (p.status = 'disetujui' OR p.status IS NULL)
            ORDER BY p.tanggal_penyaluran DESC
        ", [$penerimaId]);

        return $query->getResultArray();
    }

    private function getPendingPenyaluran(int $penerimaId): array
    {
        $db = \Config\Database::connect();

        // Get pending penyaluran
        $query = $db->query("
            SELECT 
                p.*,
                k.judul as kampanye_judul,
                k.gambar as kampanye_gambar
            FROM penyaluran p
            JOIN kampanye k ON k.id = p.kampanye_id
            WHERE p.penerima_id = ?
            AND p.status = 'pending'
            ORDER BY p.created_at DESC
        ", [$penerimaId]);

        return $query->getResultArray();
    }
}
