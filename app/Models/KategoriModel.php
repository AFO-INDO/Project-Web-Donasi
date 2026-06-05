<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table            = 'kategori_bantuan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_kategori',
        'deskripsi',
        'icon',
        'is_active',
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
        'nama_kategori' => 'required|min_length[3]|max_length[100]',
    ];

    protected $validationMessages = [
        'nama_kategori' => [
            'required'   => 'Nama kategori harus diisi.',
            'min_length' => 'Nama kategori minimal 3 karakter.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getActiveKategori(): array
    {
        return $this->where('is_active', 1)->findAll();
    }

    public function hasKampanye(int $id): bool
    {
        $db = \Config\Database::connect();
        $count = $db->table('kampanye')
            ->where('kategori_id', $id)
            ->countAllResults();
        return $count > 0;
    }
}
