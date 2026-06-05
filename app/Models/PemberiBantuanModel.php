<?php

namespace App\Models;

use CodeIgniter\Model;

class PemberiBantuanModel extends Model
{
    protected $table            = 'pemberi_bantuan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'nama',
        'email',
        'no_telepon',
        'alamat',
        'pekerjaan',
        'status',
        'total_donasi',
        'jumlah_donasi',
        'tanggal_daftar',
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
        'nama'  => 'required|min_length[3]|max_length[100]',
        'email' => 'required|valid_email|is_unique[pemberi_bantuan.email,id,{id}]',
    ];

    protected $validationMessages = [
        'nama' => [
            'required'   => 'Nama harus diisi.',
            'min_length' => 'Nama minimal 3 karakter.',
        ],
        'email' => [
            'required'    => 'Email harus diisi.',
            'valid_email' => 'Format email tidak valid.',
            'is_unique'   => 'Email sudah terdaftar.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getVerified()
    {
        return $this->where('status', 'terverifikasi')->findAll();
    }

    public function getPending()
    {
        return $this->where('status', 'pending')->findAll();
    }

    public function getByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    public function getByUserId(int $userId): ?array
    {
        return $this->where('user_id', $userId)->first();
    }

    public function updateTotalDonasi(int $id, float $amount): bool
    {
        $pemberi = $this->find($id);
        if (!$pemberi) {
            return false;
        }

        return $this->update($id, [
            'total_donasi'  => $pemberi['total_donasi'] + $amount,
            'jumlah_donasi' => $pemberi['jumlah_donasi'] + 1,
        ]);
    }

    public function getTopDonatur(int $limit = 10): array
    {
        return $this->where('status', 'terverifikasi')
            ->orderBy('total_donasi', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    public function countVerified(): int
    {
        return $this->where('status', 'terverifikasi')->countAllResults();
    }

    public function countPending(): int
    {
        return $this->where('status', 'pending')->countAllResults();
    }
}
