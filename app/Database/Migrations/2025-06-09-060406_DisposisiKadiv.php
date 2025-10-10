<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DisposisiKadiv extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_disposisi'          => [
                'type'           => 'INT',
                'constraint'     => 5,
                'auto_increment' => true
            ],
            'surat_masuk_id'       => [
                'type'           => 'INT'
            ],
            'user_id'       => [
                'type'           => 'INT'
            ],
        ]);

        // Membuat primary key
        $this->forge->addKey('id_disposisi', TRUE);
        $this->forge->createTable('disposisi_kadiv', TRUE);
    }

    public function down()
    {
        $this->forge->dropTable('disposisi_kadiv');
    }
}
