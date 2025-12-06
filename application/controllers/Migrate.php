<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migrate extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Load the migration library
        $this->load->library('migration');
    }

    // Run all migrations to the latest version
    public function index()
    {
        if ($this->migration->latest() === false) {
            show_error($this->migration->error_string());
        } else {
            echo 'All migrations ran successfully!';
        }
    }

    public function fresh()
    {
        // Roll back everything
        $this->migration->version(0);

        // Run all migrations again
        if ($this->migration->latest() === false) {
            show_error($this->migration->error_string());
        }

        echo '✅ Migration FRESH completed!';
    }

    // Run a specific migration version
    public function version($version)
    {
        if ($this->migration->version($version) === false) {
            show_error($this->migration->error_string());
        } else {
            echo "Migration to version $version ran successfully!";
        }
    }
}
