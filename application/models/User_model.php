<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    protected $table = 'users';

    public function getUserById($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function authenticate($email, $password)
    {
        $user = $this->db->get_where($this->table, ['email' => $email])->row();
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }

    public function getAllUsers()
    {
        return $this->db->get($this->table)->result();
    }

    public function updateUser($id, $data)
    {
        return $this->db->where('id', $id)->update($this->table, $data);
    }
}
