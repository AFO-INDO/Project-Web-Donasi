<?php

namespace App\Models;

use CodeIgniter\Model;

class PenerimaBantuanModel extends Model
{
    protected $table            = 'penerima_bantuan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'nama',
        'nik',
        'no_telepon',
        'alamat',
        'kebutuhan',
        'status',
        'status_verifikasi',
        'total_bantuan_diterima',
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
        'nama'   => 'required|min_length[3]|max_length[100]',
        'nik'    => 'required|exact_length[16]|is_unique[penerima_bantuan.nik,id,{id}]',
        'alamat' => 'required',
    ];

    protected $validationMessages = [
        'nama' => [
            'required'   => 'Nama harus diisi.',
            'min_length' => 'Nama minimal 3 karakter.',
        ],
        'nik' => [
            'required'     => 'NIK harus diisi.',
            'exact_length' => 'NIK harus 16 digit.',
            'is_unique'    => 'NIK sudah terdaftar.',
        ],
        'alamat' => [
            'required' => 'Alamat harus diisi.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getVerified(): array
    {
        return $this->where('status_verifikasi', 'terverifikasi')->findAll();
    }

    public function updateTotalBantuan(int $penerimaId): bool
    {
        $db = \Config\Database::connect();
        $result = $db->table('penyaluran')
            ->selectSum('jumlah_disalurkan', 'total')
            ->where('penerima_id', $penerimaId)
            ->get()
            ->getRowArray();

        $total = $result['total'] ?? 0;
        return $this->update($penerimaId, ['total_bantuan_diterima' => $total]);
    }

    public function verify(int $id): bool
    {
        return $this->update($id, ['status_verifikasi' => 'terverifikasi']);
    }

    public function reject(int $id): bool
    {
        return $this->update($id, ['status_verifikasi' => 'ditolak']);
    }
}
