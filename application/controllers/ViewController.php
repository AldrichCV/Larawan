<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ViewController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Enforce login for all methods
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }

        // Load models used across methods
        $this->load->model('Booking_model');
        $this->load->model('Package_model');
        $this->load->model('Category_model');
    }

    // Dashboard page
    public function dashboard()
    {
        $user_id = $this->session->userdata('user_id');

        $data['upcoming_bookings'] = $this->Booking_model->getUpcomingBookings($user_id);
        $data['packages'] = $this->Package_model->getAllPackages();
        $data['categories'] = $this->Category_model->getAllCategories();

        // Load content view as a string
        $content = $this->load->view('components/client/client_dashboard', $data, true);

        // Render main layout with content
        $this->load->view('layouts/app', [
            'title' => 'Dashboard',
            'active_menu' => 'dashboard',
            'content' => $content,
        ]);
    }

    // Packages page
    public function packages()
    {
        // Fetch all packages and categories
        $data['packages'] = $this->Package_model->getAllPackages();
        $data['categories'] = $this->Category_model->getAllCategories();

        $content = $this->load->view('components/client/packages_list', $data, true);

        $this->load->view('layouts/app', [
            'title' => 'Packages',
            'active_menu' => 'packages',
            'content' => $content,
        ]);
    }

    // Bookings page
    public function bookings()
    {
        $user_id = $this->session->userdata('user_id');

        // Fetch bookings for logged-in user
        $data['bookings'] = $this->Booking_model->getBookingsByUser($user_id);
        $data['packages'] = $this->Package_model->getAllPackages();
        $data['categories'] = $this->Category_model->getAllCategories();

        $content = $this->load->view('components/client/booking_list', $data, true);

        $this->load->view('layouts/app', [
            'title' => 'My Bookings',
            'active_menu' => 'bookings',
            'content' => $content,
        ]);
    }
}
