<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Authenticator extends CI_Model
{
    public function createUser($data)
    {
        $this->db->insert('users', $data);
    }

    public function authenticateUser($email, $password)
    {
        // Query to get the user by email
        $this->db->where('email', $email);
        $query = $this->db->get('users'); // Assuming the table name is 'users'

        // Check if the user exists and if the password matches
        if ($query->num_rows() > 0) {
            $user = $query->row(); // Get the first row (user)
            // Check if password matches
            if (password_verify($password, $user->password)) {
                return $user; // Return the user data if credentials are correct
            }
        }

        // Return false if no matching user or incorrect password
        return false;
    }
}
