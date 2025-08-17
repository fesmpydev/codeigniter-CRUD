<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Movie extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'auto_increment' => true
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => '100'
            ],
            'category' => [
                'type' => 'VARCHAR',
                'constraint' => '100'
            ],
            'anio' => [
                'type' => 'INT',
                'constraint' => '4'
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('movies');
    }

    public function down()
    {
        $this->forge->dropTable('movies');
    }
}
