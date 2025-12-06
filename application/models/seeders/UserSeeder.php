<?php
defined('BASEPATH') or exit('No direct script access allowed');

class UserSeeder extends CI_Model
{
    public function run()
    {
        // ✅ Optional: Clear table before seeding
        $this->db->truncate('users');

        $data = array(
            // ✅ ADMINS (2)
            array(
                'first_name' => 'System',
                'last_name' => 'Admin',
                'email' => 'admin1@larawan.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
            ),
            array(
                'first_name' => 'Main',
                'last_name' => 'Administrator',
                'email' => 'admin2@larawan.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
            ),

            // ✅ USERS (3)
            array(
                'first_name' => 'Juan',
                'last_name' => 'Dela Cruz',
                'email' => 'user1@larawan.com',
                'password' => password_hash('user123', PASSWORD_DEFAULT),
                'role' => 'user',
            ),
            array(
                'first_name' => 'Maria',
                'last_name' => 'Santos',
                'email' => 'user2@larawan.com',
                'password' => password_hash('user123', PASSWORD_DEFAULT),
                'role' => 'user',
            ),
            array(
                'first_name' => 'Pedro',
                'last_name' => 'Reyes',
                'email' => 'user3@larawan.com',
                'password' => password_hash('user123', PASSWORD_DEFAULT),
                'role' => 'user',
            ),
        );

        $this->db->insert_batch('users', $data);

        echo "Users seeded successfully!\n";
    }
}
