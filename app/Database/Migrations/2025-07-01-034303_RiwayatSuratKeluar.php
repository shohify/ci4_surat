<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RiwayatSuratKeluar extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'surat_keluar_id' => [
                'type' => 'INT',
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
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
        $this->forge->createTable('riwayat_surat_keluar', TRUE);
    }

    public function down()
    {
        $this->forge->dropTable('riwayat_surat_keluar');
    }
}
