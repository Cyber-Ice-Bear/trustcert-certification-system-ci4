<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSertifikatTable extends Migration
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

            'nomor_sertifikat' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],

            'nama_peserta' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],

            'nama_pelatihan' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],

            'tanggal_pelatihan' => [
                'type' => 'DATE',
            ],

            'penyelenggara' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],

            'hash_code' => [
                'type' => 'TEXT',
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
        $this->forge->createTable('sertifikat');
    }

    public function down()
    {
        $this->forge->dropTable('sertifikat');
    }
}