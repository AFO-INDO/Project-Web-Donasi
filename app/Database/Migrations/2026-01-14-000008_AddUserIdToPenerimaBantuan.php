<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserIdToPenerimaBantuan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('penerima_bantuan', [
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id',
            ],
        ]);

        // Add foreign key
        $this->db->query('ALTER TABLE penerima_bantuan ADD CONSTRAINT fk_penerima_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE penerima_bantuan DROP FOREIGN KEY fk_penerima_user');
        $this->forge->dropColumn('penerima_bantuan', 'user_id');
    }
}
