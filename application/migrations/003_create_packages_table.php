<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_packages_table extends CI_Migration
{
    public function up()
    {
        $this->dbforge->add_field([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'package_code' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'description' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'created_at DATETIME DEFAULT CURRENT_TIMESTAMP',
        ]);

        $this->dbforge->add_key('id', true);
        $this->dbforge->create_table('packages');
    }

    public function down()
    {
        $this->dbforge->drop_table('packages', true);
    }
}
