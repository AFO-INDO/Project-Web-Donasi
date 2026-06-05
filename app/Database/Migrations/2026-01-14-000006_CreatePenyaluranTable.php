<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePenyaluranTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kampanye_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'penerima_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'jumlah_disalurkan' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'tanggal_penyaluran' => [
                'type' => 'DATE',
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'bukti_penyaluran' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('kampanye_id', 'kampanye', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('penerima_id', 'penerima_bantuan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('penyaluran');
    }

    public function down()
    {
        $this->forge->dropTable('penyaluran');
    }
}
