<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SubDivisi extends Migration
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
            'divisi_id' => [
                'type' => 'INT',
            ],
            'nama_sub_divisi' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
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
        $this->forge->createTable('sub_divisi', TRUE);
    }

    public function down()
    {
        $this->forge->dropTable('sub_divisi');
    }
}
