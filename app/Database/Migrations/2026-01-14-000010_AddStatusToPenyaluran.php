<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusToPenyaluran extends Migration
{
    public function up()
    {
        $this->forge->addColumn('penyaluran', [
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'disetujui', 'ditolak'],
                'default'    => 'pending',
                'after'      => 'bukti_penyaluran',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('penyaluran', 'status');
    }
}
