<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Booking extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Load models and libraries
        $this->load->model('Booking_model');
        $this->load->model('Package_model'); // For the package dropdown
        $this->load->model('Category_model'); // For the category dropdown
        $this->load->helper(['url', 'form']);
        $this->load->library('form_validation');
    }
    /**
     * Show booking page with modal/form
     */
    public function index()
    {
        $data['categories'] = $this->Category_model->getAllCategories();
        $data['packages'] = $this->Package_model->getAllpackages();
        $data['bookings'] = $this->Booking_model->getAllbookings();
        $this->load->view('bookings/index', $data); // Your view with modal form
    }

    public function categories()
    {
        $categories = $this->Category->getAllCategories();

        $this->output->set_content_type('application/json')->set_output(
            json_encode([
                'success' => true,
                'categories' => $categories,
            ]),
        );
    }

    /**
     * Create a new booking (AJAX endpoint)
     */
    public function create()
    {
        if (!$this->input->is_ajax_request()) {
            show_error('No direct access allowed');
        }

        // Validate input
        $this->form_validation->set_rules('event_name', 'Event Name', 'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('category_id', 'Category', 'required|integer');
        $this->form_validation->set_rules('package_id', 'Package', 'required|integer');
        $this->form_validation->set_rules('booking_date', 'Booking Date', 'required');
        $this->form_validation->set_rules('location', 'Location', 'required');

        if ($this->form_validation->run() === false) {
            echo json_encode([
                'success' => false,
                'message' => validation_errors(),
            ]);
            return;
        }

        $data = [
            'event_name' => $this->input->post('event_name'),
            'category_id' => $this->input->post('category_id'),
            'package_id' => $this->input->post('package_id'),
            'booking_date' => $this->input->post('booking_date'),
            'booking_time' => $this->input->post('booking_time'),
            'client_id' => $this->session->userdata('user_id'), // Assuming user is logged in
            'location' => $this->input->post('location'),
            //'notes' => $this->input->post('notes'),
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $insert_id = $this->Booking_model->createBooking($data);

        if ($insert_id) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create booking']);
        }
    }

    /**
     * Get a single booking (AJAX)
     */
    public function get($id)
    {
        if (!$this->input->is_ajax_request()) {
            show_error('No direct access allowed');
        }

        $booking = $this->Booking_model->get_booking($id);
        if ($booking) {
            echo json_encode(['success' => true, 'data' => $booking]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Booking not found']);
        }
    }

    /**
     * Update a booking (AJAX)
     */
    public function update()
    {
        if (!$this->input->is_ajax_request()) {
            show_error('No direct access allowed');
        }

        $id = $this->input->post('booking_id'); // <- get from form

        // Validation
        $this->form_validation->set_rules('event_name', 'Event Name', 'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('category_id', 'Category', 'required|integer');
        $this->form_validation->set_rules('package_id', 'Package', 'required|integer');
        $this->form_validation->set_rules('booking_date', 'Booking Date', 'required');
        $this->form_validation->set_rules('location', 'Location', 'required');

        if ($this->form_validation->run() === false) {
            echo json_encode([
                'success' => false,
                'message' => validation_errors(),
            ]);
            return;
        }

        $data = [
            'event_name' => $this->input->post('event_name'),
            'category_id' => $this->input->post('category_id'),
            'package_id' => $this->input->post('package_id'),
            'booking_date' => $this->input->post('booking_date'),
            'booking_time' => $this->input->post('booking_time'),
            'location' => $this->input->post('location'),
            //'notes' => $this->input->post('notes'),
            'status' => 'pending',
        ];

        $updated = $this->Booking_model->updateBooking($id, $data);

        if ($updated) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update booking']);
        }
    }

    public function cancel()
    {
        // Optional: keep AJAX check
        // if (!$this->input->is_ajax_request()) {
        //     show_error('No direct access allowed');
        // }

        // Read JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        $id = $data['id'] ?? null;

        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Booking ID is required']);
            return;
        }

        $updated = $this->Booking_model->cancelBooking($id);

        if ($updated) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to cancel booking']);
        }
    }

    /**
     * Delete a booking (AJAX)
     */
    public function delete($id)
    {
        if (!$this->input->is_ajax_request()) {
            show_error('No direct access allowed');
        }

        $deleted = $this->Booking_model->delete_booking($id);
        if ($deleted) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete booking']);
        }
    }
}
