<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DatabaseSeeder extends CI_Model
{
    public function run()
    {
        $this->load->model('seeders/CategorySeeder');
        $this->load->model('seeders/PackageSeeder');
        $this->load->model('seeders/UserSeeder');

        $this->CategorySeeder->run();
        $this->PackageSeeder->run();
        $this->UserSeeder->run();
    }
}
