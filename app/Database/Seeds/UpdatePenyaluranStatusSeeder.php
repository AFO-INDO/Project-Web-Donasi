<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UpdatePenyaluranStatusSeeder extends Seeder
{
    public function run()
    {
        // Update all penyaluran with NULL status to 'disetujui'
        $this->db->query("UPDATE penyaluran SET status = 'disetujui' WHERE status IS NULL OR status = ''");

        echo "Updated penyaluran status to 'disetujui' for all NULL/empty records.\n";
    }
}
