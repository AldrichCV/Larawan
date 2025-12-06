<?php
defined('BASEPATH') or exit('No direct script access allowed');

class UserAuthentication extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
    }

    public function loginView()
    {
        $this->load->view('auth/authHeader');
        $this->load->view('auth/login');
    }

    public function registerView()
    {
        $this->load->view('auth/authHeader');
        $this->load->view('auth/register');
    }

    public function register()
    {
        // Read raw JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        // Extract fields safely
        $first_name = $data['first_name'] ?? null;
        $last_name = $data['last_name'] ?? null;
        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;
        $confirm = $data['confirmPassword'] ?? null;

        // Validation
        if (!$first_name || !$last_name || !$email || !$password || !$confirm) {
            echo json_encode(['success' => false, 'message' => 'All fields are required']);
            return;
        }

        if ($password !== $confirm) {
            echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
            return;
        }

        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Save to DB
        $this->load->model('auth/Authenticator');
        $this->Authenticator->createUser([
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'password' => $hashed,
            'role' => 'user',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // Check if insertion worked
        if ($this->db->affected_rows() > 0) {
            // Get the inserted user ID
            $user_id = $this->db->insert_id();

            // Automatically log in the user by setting session
            $this->session->set_userdata([
                'user_id' => $user_id,
                'user_name' => $first_name,
                'user_email' => $email,
                'logged_in' => true,
            ]);

            echo json_encode(['success' => true, 'message' => 'Account created successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create account']);
        }
    }

    public function login()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $this->load->model('auth/Authenticator');

        $user = $this->Authenticator->authenticateUser($email, $password);

        if ($user) {
            // Set complete session data here
            $this->session->set_userdata([
                'user_id' => $user->id,
                'user_name' => $user->first_name, // add name
                'user_email' => $user->email,
                'logged_in' => true, // add logged_in flag
            ]);

            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
        }
    }

    public function logout()
    {
        // Destroy all session data
        $this->session->sess_destroy();

        // Optional: flash message
        $this->session->set_flashdata('logout_success', 'You have successfully logged out.');

        // Redirect to login page
        redirect('login');
    }
}
