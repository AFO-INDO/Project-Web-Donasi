<?php

namespace App\Models;

use CodeIgniter\Model;

class KampanyeModel extends Model
{
    protected $table            = 'kampanye';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kategori_id',
        'judul',
        'slug',
        'deskripsi',
        'target_dana',
        'dana_terkumpul',
        'dana_tersalurkan',
        'tanggal_mulai',
        'tanggal_selesai',
        'gambar',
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
        'kategori_id'     => 'required|integer',
        'judul'           => 'required|min_length[5]|max_length[200]',
        'slug'            => 'required|is_unique[kampanye.slug,id,{id}]',
        'deskripsi'       => 'required',
        'target_dana'     => 'required|decimal',
        'tanggal_mulai'   => 'required|valid_date',
        'tanggal_selesai' => 'required|valid_date',
    ];

    protected $validationMessages = [
        'judul' => [
            'required'   => 'Judul kampanye harus diisi.',
            'min_length' => 'Judul kampanye minimal 5 karakter.',
        ],
        'slug' => [
            'required'  => 'Slug harus diisi.',
            'is_unique' => 'Slug sudah digunakan.',
        ],
        'deskripsi' => [
            'required' => 'Deskripsi kampanye harus diisi.',
        ],
        'target_dana' => [
            'required' => 'Target dana harus diisi.',
            'decimal'  => 'Target dana harus berupa angka.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['generateSlug'];
    protected $beforeUpdate   = ['generateSlug'];

    protected function generateSlug(array $data): array
    {
        if (isset($data['data']['judul']) && empty($data['data']['slug'])) {
            $data['data']['slug'] = url_title($data['data']['judul'], '-', true);
        }
        return $data;
    }

    public function getActiveKampanye(): array
    {
        return $this->select('kampanye.*, kategori_bantuan.nama_kategori')
            ->join('kategori_bantuan', 'kategori_bantuan.id = kampanye.kategori_id')
            ->where('kampanye.status', 'aktif')
            ->orderBy('kampanye.created_at', 'DESC')
            ->findAll();
    }

    public function getBySlug(string $slug): ?array
    {
        return $this->select('kampanye.*, kategori_bantuan.nama_kategori')
            ->join('kategori_bantuan', 'kategori_bantuan.id = kampanye.kategori_id')
            ->where('kampanye.slug', $slug)
            ->first();
    }

    public function calculateProgress(array $kampanye): float
    {
        if ($kampanye['target_dana'] <= 0) {
            return 0;
        }
        return round(($kampanye['dana_terkumpul'] / $kampanye['target_dana']) * 100, 2);
    }

    public function updateDanaTerkumpul(int $kampanyeId): bool
    {
        $db = \Config\Database::connect();
        $result = $db->table('transaksi_donasi')
            ->selectSum('jumlah_donasi', 'total')
            ->where('kampanye_id', $kampanyeId)
            ->where('status', 'berhasil')
            ->get()
            ->getRowArray();

        $total = $result['total'] ?? 0;
        return $this->update($kampanyeId, ['dana_terkumpul' => $total]);
    }

    public function updateDanaTersalurkan(int $kampanyeId): bool
    {
        $db = \Config\Database::connect();
        $result = $db->table('penyaluran')
            ->selectSum('jumlah_disalurkan', 'total')
            ->where('kampanye_id', $kampanyeId)
            ->get()
            ->getRowArray();

        $total = $result['total'] ?? 0;
        return $this->update($kampanyeId, ['dana_tersalurkan' => $total]);
    }

    public function getDonorCount(int $kampanyeId): int
    {
        $db = \Config\Database::connect();
        return $db->table('transaksi_donasi')
            ->where('kampanye_id', $kampanyeId)
            ->where('status', 'berhasil')
            ->countAllResults();
    }

    public function getTopKampanye(int $limit = 5): array
    {
        return $this->where('status', 'aktif')
            ->orderBy('dana_terkumpul', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    public function getActiveCount(): int
    {
        return $this->where('status', 'aktif')->countAllResults();
    }

    /**
     * Check if campaign target is reached and auto-complete it
     * Returns true if campaign was completed, false otherwise
     */
    public function checkAndAutoComplete(int $kampanyeId): bool
    {
        $kampanye = $this->find($kampanyeId);
        if (!$kampanye) {
            return false;
        }

        // Only check active campaigns
        if ($kampanye['status'] !== 'aktif') {
            return false;
        }

        // Check if target is reached
        if ($kampanye['dana_terkumpul'] >= $kampanye['target_dana']) {
            // Update status to 'selesai'
            $this->update($kampanyeId, [
                'status' => 'selesai'
            ]);

            // Log the completion for notification
            $this->logCampaignCompletion($kampanyeId, $kampanye['judul'], $kampanye['dana_terkumpul'], $kampanye['target_dana']);

            return true;
        }

        return false;
    }

    /**
     * Log campaign completion for admin notification
     */
    protected function logCampaignCompletion(int $kampanyeId, string $judul, float $danaTerkumpul, float $targetDana): void
    {
        $session = session();
        $completedCampaigns = $session->get('completed_campaigns') ?? [];

        $completedCampaigns[] = [
            'id' => $kampanyeId,
            'judul' => $judul,
            'dana_terkumpul' => $danaTerkumpul,
            'target_dana' => $targetDana,
            'completed_at' => date('Y-m-d H:i:s')
        ];

        $session->set('completed_campaigns', $completedCampaigns);
    }

    /**
     * Get recently completed campaigns (target reached)
     */
    public function getRecentlyCompletedCampaigns(int $limit = 5): array
    {
        return $this->where('status', 'selesai')
            ->where('dana_terkumpul >= target_dana')
            ->orderBy('updated_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get campaigns that just reached their target (for notification)
     */
    public function getNewlyCompletedCampaigns(): array
    {
        $session = session();
        $completed = $session->get('completed_campaigns') ?? [];

        // Clear after reading
        $session->remove('completed_campaigns');

        return $completed;
    }

    /**
     * Get count of completed campaigns
     */
    public function getCompletedCount(): int
    {
        return $this->where('status', 'selesai')->countAllResults();
    }
}
