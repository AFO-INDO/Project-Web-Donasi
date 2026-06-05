<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiDonasiModel extends Model
{
    protected $table            = 'transaksi_donasi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kode_transaksi',
        'user_id',
        'kampanye_id',
        'jumlah_donasi',
        'metode_pembayaran',
        'status',
        'bukti_pembayaran',
        'pesan',
        'is_anonim',
        'tanggal_donasi',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'user_id'           => 'required|integer',
        'kampanye_id'       => 'required|integer',
        'jumlah_donasi'     => 'required|decimal|greater_than_equal_to[10000]',
        'metode_pembayaran' => 'required',
    ];

    protected $validationMessages = [
        'jumlah_donasi' => [
            'required'              => 'Jumlah donasi harus diisi.',
            'decimal'               => 'Jumlah donasi harus berupa angka.',
            'greater_than_equal_to' => 'Jumlah donasi minimal Rp 10.000.',
        ],
        'metode_pembayaran' => [
            'required' => 'Metode pembayaran harus dipilih.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['setKodeTransaksi', 'setTanggalDonasi'];

    protected function setKodeTransaksi(array $data): array
    {
        if (empty($data['data']['kode_transaksi'])) {
            $data['data']['kode_transaksi'] = $this->generateKodeTransaksi();
        }
        return $data;
    }

    protected function setTanggalDonasi(array $data): array
    {
        if (empty($data['data']['tanggal_donasi'])) {
            $data['data']['tanggal_donasi'] = date('Y-m-d H:i:s');
        }
        return $data;
    }

    public function generateKodeTransaksi(): string
    {
        $prefix = 'DNT';
        $date = date('Ymd');
        $random = strtoupper(bin2hex(random_bytes(4)));
        return $prefix . $date . $random;
    }

    public function getByUser(int $userId): array
    {
        return $this->select('transaksi_donasi.*, kampanye.judul as kampanye_judul')
            ->join('kampanye', 'kampanye.id = transaksi_donasi.kampanye_id')
            ->where('transaksi_donasi.user_id', $userId)
            ->orderBy('transaksi_donasi.tanggal_donasi', 'DESC')
            ->findAll();
    }

    public function getByKampanye(int $kampanyeId): array
    {
        return $this->select('transaksi_donasi.*, users.nama as donatur_nama')
            ->join('users', 'users.id = transaksi_donasi.user_id')
            ->where('transaksi_donasi.kampanye_id', $kampanyeId)
            ->where('transaksi_donasi.status', 'berhasil')
            ->orderBy('transaksi_donasi.tanggal_donasi', 'DESC')
            ->findAll();
    }

    public function getTotalByUser(int $userId): float
    {
        $result = $this->selectSum('jumlah_donasi', 'total')
            ->where('user_id', $userId)
            ->where('status', 'berhasil')
            ->first();
        return (float) ($result['total'] ?? 0);
    }

    public function getTotalDonasi(): float
    {
        $result = $this->selectSum('jumlah_donasi', 'total')
            ->where('status', 'berhasil')
            ->first();
        return (float) ($result['total'] ?? 0);
    }

    public function getRecentTransactions(int $limit = 10): array
    {
        return $this->select('transaksi_donasi.*, users.nama as donatur_nama, kampanye.judul as kampanye_judul')
            ->join('users', 'users.id = transaksi_donasi.user_id')
            ->join('kampanye', 'kampanye.id = transaksi_donasi.kampanye_id')
            ->orderBy('transaksi_donasi.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    public function confirmPayment(int $id): array
    {
        $transaksi = $this->find($id);
        if (!$transaksi) {
            return ['success' => false, 'campaign_completed' => false];
        }

        $this->update($id, ['status' => 'berhasil']);

        // Update kampanye dana_terkumpul
        $kampanyeModel = new KampanyeModel();
        $kampanyeModel->updateDanaTerkumpul($transaksi['kampanye_id']);

        // Check if campaign target is reached and auto-complete
        $campaignCompleted = $kampanyeModel->checkAndAutoComplete($transaksi['kampanye_id']);

        return [
            'success' => true,
            'campaign_completed' => $campaignCompleted,
            'kampanye_id' => $transaksi['kampanye_id']
        ];
    }

    public function getPendingDonations(): array
    {
        return $this->select('transaksi_donasi.*, users.nama as donatur_nama, users.email as donatur_email, kampanye.judul as kampanye_judul')
            ->join('users', 'users.id = transaksi_donasi.user_id')
            ->join('kampanye', 'kampanye.id = transaksi_donasi.kampanye_id')
            ->where('transaksi_donasi.status', 'pending')
            ->orderBy('transaksi_donasi.created_at', 'ASC')
            ->findAll();
    }

    public function getByUserWithDetails(int $userId): array
    {
        return $this->select('transaksi_donasi.*, kampanye.judul as kampanye_judul, kampanye.gambar as kampanye_gambar, kategori_bantuan.nama_kategori as kategori_nama')
            ->join('kampanye', 'kampanye.id = transaksi_donasi.kampanye_id')
            ->join('kategori_bantuan', 'kategori_bantuan.id = kampanye.kategori_id', 'left')
            ->where('transaksi_donasi.user_id', $userId)
            ->orderBy('transaksi_donasi.tanggal_donasi', 'DESC')
            ->findAll();
    }

    public function getDetailByKode(string $kode): ?array
    {
        return $this->select('transaksi_donasi.*, users.nama as donatur_nama, users.email as donatur_email, users.no_telepon as donatur_telepon, kampanye.judul as kampanye_judul, kategori_bantuan.nama_kategori as kategori_nama')
            ->join('users', 'users.id = transaksi_donasi.user_id')
            ->join('kampanye', 'kampanye.id = transaksi_donasi.kampanye_id')
            ->join('kategori_bantuan', 'kategori_bantuan.id = kampanye.kategori_id', 'left')
            ->where('transaksi_donasi.kode_transaksi', $kode)
            ->first();
    }
}
