<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Package_model extends CI_Model
{
    protected $table = 'packages';

    public function getAllPackages()
    {
        return $this->db->order_by('id', 'ASC')->get($this->table)->result();
    }

    public function getPackageById($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function createPackage($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function updatePackage($id, $data)
    {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function deletePackage($id)
    {
        return $this->db->where('id', $id)->delete($this->table);
    }
}
