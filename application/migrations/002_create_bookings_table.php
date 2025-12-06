<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_bookings_table extends CI_Migration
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
            'event_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'package_id' => [
                'type' => 'INT',
            ],

            'category_id' => [
                'type' => 'INT',
            ],
            'client_id' => [
                'type' => 'INT',
            ],
            'booking_date' => [
                'type' => 'DATE',
            ],
            'booking_time' => [
                'type' => 'TIME',
            ],
            'location' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'created_at DATETIME DEFAULT CURRENT_TIMESTAMP',
        ]);

        $this->dbforge->add_key('id', true);
        $this->dbforge->create_table('bookings');
    }

    public function down()
    {
        $this->dbforge->drop_table('bookings', true);
    }
}
