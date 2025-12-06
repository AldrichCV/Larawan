<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Category_model extends CI_Model
{
    protected $table = 'categories';

    public function getAllCategories()
    {
        return $this->db->order_by('id', 'ASC')->get($this->table)->result();
    }

    public function getCategoryById($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function createCategory($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function updateCategory($id, $data)
    {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function deleteCategory($id)
    {
        return $this->db->where('id', $id)->delete($this->table);
    }
}
