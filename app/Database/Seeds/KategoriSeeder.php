<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_kategori' => 'Bencana Alam',
                'deskripsi'     => 'Bantuan untuk korban bencana alam seperti gempa bumi, banjir, tanah longsor, dan lainnya.',
                'icon'          => 'fa-house-damage',
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_kategori' => 'Pendidikan',
                'deskripsi'     => 'Bantuan untuk pendidikan seperti beasiswa, perlengkapan sekolah, dan pembangunan fasilitas pendidikan.',
                'icon'          => 'fa-graduation-cap',
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_kategori' => 'Kesehatan',
                'deskripsi'     => 'Bantuan untuk biaya pengobatan, operasi, dan kebutuhan medis lainnya.',
                'icon'          => 'fa-heartbeat',
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_kategori' => 'Sosial',
                'deskripsi'     => 'Bantuan sosial untuk masyarakat kurang mampu, panti asuhan, dan kegiatan sosial lainnya.',
                'icon'          => 'fa-hands-helping',
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_kategori' => 'Infrastruktur',
                'deskripsi'     => 'Bantuan untuk pembangunan dan perbaikan infrastruktur seperti jalan, jembatan, dan fasilitas umum.',
                'icon'          => 'fa-building',
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('kategori_bantuan')->insertBatch($data);
    }
}
