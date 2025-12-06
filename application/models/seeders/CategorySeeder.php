<?php
defined('BASEPATH') or exit('No direct script access allowed');

class CategorySeeder extends CI_Model
{
    public function run()
    {
        // Sample categories
        $categories = array(
            array('category_name' => 'Wedding'),
            array('category_name' => 'Burial'),
            array('category_name' => 'Debut'),
            array('category_name' => 'Birthday'),
            array('category_name' => 'Corporate Event'),
        );

        // Insert each category
        $this->db->insert_batch('categories', $categories);

        echo "Categories seeded!\n";
    }
}
