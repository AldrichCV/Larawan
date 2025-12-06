<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Seed extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('seeders/DatabaseSeeder', 'seeder');
    }

    public function index()
    {
        $this->seeder->run();
        echo 'All seeders ran successfully!';
    }
}
