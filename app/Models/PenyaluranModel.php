<?php

namespace App\Models;

use CodeIgniter\Model;

class PenyaluranModel extends Model
{
    protected $table            = 'penyaluran';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kampanye_id',
        'penerima_id',
        'jumlah_disalurkan',
        'tanggal_penyaluran',
        'keterangan',
        'bukti_penyaluran',
        'status',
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
        'kampanye_id'        => 'required|integer',
        'penerima_id'        => 'required|integer',
        'jumlah_disalurkan'  => 'required|decimal|greater_than[0]',
        'tanggal_penyaluran' => 'required|valid_date',
    ];

    protected $validationMessages = [
        'jumlah_disalurkan' => [
            'required'     => 'Jumlah penyaluran harus diisi.',
            'decimal'      => 'Jumlah penyaluran harus berupa angka.',
            'greater_than' => 'Jumlah penyaluran harus lebih dari 0.',
        ],
        'tanggal_penyaluran' => [
            'required'   => 'Tanggal penyaluran harus diisi.',
            'valid_date' => 'Format tanggal tidak valid.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function validateAmount(int $kampanyeId, float $amount): bool
    {
        $kampanyeModel = new KampanyeModel();
        $kampanye = $kampanyeModel->find($kampanyeId);

        if (!$kampanye) {
            return false;
        }

        $availableFunds = $kampanye['dana_terkumpul'] - $kampanye['dana_tersalurkan'];
        return $amount <= $availableFunds;
    }

    public function getAvailableFunds(int $kampanyeId): float
    {
        $kampanyeModel = new KampanyeModel();
        $kampanye = $kampanyeModel->find($kampanyeId);

        if (!$kampanye) {
            return 0;
        }

        return $kampanye['dana_terkumpul'] - $kampanye['dana_tersalurkan'];
    }

    public function getByKampanye(int $kampanyeId): array
    {
        return $this->select('penyaluran.*, penerima_bantuan.nama as penerima_nama')
            ->join('penerima_bantuan', 'penerima_bantuan.id = penyaluran.penerima_id')
            ->where('penyaluran.kampanye_id', $kampanyeId)
            ->orderBy('penyaluran.tanggal_penyaluran', 'DESC')
            ->findAll();
    }

    public function getByPenerima(int $penerimaId): array
    {
        return $this->select('penyaluran.*, kampanye.judul as kampanye_judul')
            ->join('kampanye', 'kampanye.id = penyaluran.kampanye_id')
            ->where('penyaluran.penerima_id', $penerimaId)
            ->orderBy('penyaluran.tanggal_penyaluran', 'DESC')
            ->findAll();
    }

    public function getTotalPenyaluran(): float
    {
        $result = $this->selectSum('jumlah_disalurkan', 'total')->first();
        return (float) ($result['total'] ?? 0);
    }

    // Custom errors storage
    protected $customErrors = [];

    public function getCustomErrors(): array
    {
        return $this->customErrors;
    }

    public function createWithUpdate(array $data): bool
    {
        // Validate amount first
        if (!$this->validateAmount($data['kampanye_id'], $data['jumlah_disalurkan'])) {
            $this->customErrors = ['jumlah_disalurkan' => 'Jumlah penyaluran melebihi dana yang tersedia.'];
            return false;
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // Insert penyaluran
        $this->insert($data);

        // Update kampanye dana_tersalurkan
        $kampanyeModel = new KampanyeModel();
        $kampanyeModel->updateDanaTersalurkan($data['kampanye_id']);

        // Update penerima total_bantuan_diterima
        $penerimaModel = new PenerimaBantuanModel();
        $penerimaModel->updateTotalBantuan($data['penerima_id']);

        $db->transComplete();

        return $db->transStatus();
    }

    public function getRecentPenyaluran(int $limit = 10): array
    {
        return $this->select('penyaluran.*, kampanye.judul as kampanye_judul, penerima_bantuan.nama as penerima_nama')
            ->join('kampanye', 'kampanye.id = penyaluran.kampanye_id')
            ->join('penerima_bantuan', 'penerima_bantuan.id = penyaluran.penerima_id')
            ->orderBy('penyaluran.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    public function getByPenerimaApproved(int $penerimaId): array
    {
        return $this->select('penyaluran.*, kampanye.judul as kampanye_judul, kampanye.gambar as kampanye_gambar')
            ->join('kampanye', 'kampanye.id = penyaluran.kampanye_id')
            ->where('penyaluran.penerima_id', $penerimaId)
            ->where('penyaluran.status', 'disetujui')
            ->orderBy('penyaluran.tanggal_penyaluran', 'DESC')
            ->findAll();
    }

    public function getPendingCount(): int
    {
        return $this->where('status', 'pending')->countAllResults();
    }

    public function getApprovedCount(): int
    {
        return $this->where('status', 'disetujui')->countAllResults();
    }
}
