<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DisposisiBawah extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_disposisi_bawah' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'auto_increment' => true
            ],
            'surat_masuk_id'     => [
                'type'           => 'INT'
            ],
            'user_id'            => [
                'type'           => 'INT'
            ],
        ]);

        // Membuat primary key
        $this->forge->addKey('id_disposisi_bawah', TRUE);

        $this->forge->createTable('disposisi_bawah', TRUE);
    }

    public function down()
    {
        $this->forge->dropTable('disposisi_bawah');
    }
}
