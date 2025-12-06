<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     * 		http://example.com/index.php/welcome
     *	- or -
     * 		http://example.com/index.php/welcome/index
     *	- or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see https://codeigniter.com/userguide3/general/urls.html
     */

    public function AdminHome()
    {
        $this->load->view('AdminTemplates/adminHeader');
        $this->load->view('AdminTemplates/adminSidebar');
        $this->load->view('AdminTemplates/adminNavbar');
        $this->load->view('AdminPages/dashBoard');
        $this->load->view('AdminTemplates/adminFooter');
    }

    public function BookTable()
    {
        $this->load->view('AdminTemplates/adminHeader');
        $this->load->view('AdminTemplates/adminSidebar');
        $this->load->view('AdminTemplates/adminNavbar');
        $this->load->view('AdminPages/bookings');
        $this->load->view('AdminTemplates/adminFooter');
    }

    public function DisplayBookings()
    {
        $this->load->model('MyModels/ClientModels');

        $data['customerbookings'] = $this->ClientModels->retrieveBookings();

        if (empty($data['customerbookings'])) {
            log_message('error', 'No customer data found.');
        }
        $this->load->view('AdminTemplates/adminHeader');
        $this->load->view('AdminTemplates/adminSidebar');
        $this->load->view('AdminTemplates/adminNavbar');
        $this->load->view('AdminPages/bookings', $data);
        $this->load->view('AdminTemplates/adminFooter');
    }

    public function CancelledBookings()
    {
        $this->load->model('MyModels/ClientModels');

        $data['customerbookings'] = $this->ClientModels->retrieveBookingsforCancelledTable();

        if (empty($data['customerbookings'])) {
            log_message('error', 'No customer data found.');
        }
        $this->load->view('AdminTemplates/adminHeader');
        $this->load->view('AdminTemplates/adminSidebar');
        $this->load->view('AdminTemplates/adminNavbar');
        $this->load->view('AdminPages/canceledBookings', $data);
        $this->load->view('AdminTemplates/adminFooter');
    }

    public function updateStatus()
    {
        $this->load->model('MyModels/ClientModels');

        // Retrieve the EventId and bookingStatus from the POST data
        $EventID = $this->input->post('EventID');
        $bookingStatus = $this->input->post('bookingStatus');

        // Validate the inputs
        if ($EventID && $bookingStatus !== null) {
            // Call the model function to update the bookingStatus
            $updated = $this->ClientModels->updateStatus($EventID, $bookingStatus);

            // Check if the update was successful
            if ($updated) {
                echo 'Booking status updated successfully!';
            } else {
                echo 'Failed to update booking status.';
            }
        } else {
            echo 'Invalid data provided.';
        }
    }

    public function DisplaySingleBooking()
    {
        $this->load->model('MyModels/ClientModels');

        // Check if a search term (EventID) is submitted
        $EventID = $this->input->post('EventID');

        // If no EventID is provided, show the search page
        if (empty($EventID)) {
            $data['customerbookings'] = null; // No data to show
            $this->load->view('AdminTemplates/adminHeader');
            $this->load->view('AdminTemplates/adminSidebar');
            $this->load->view('AdminTemplates/adminNavbar');
            $this->load->view('AdminPages/bookings', $data); // Search view
            $this->load->view('AdminTemplates/adminFooter');
            return;
        }

        // Retrieve a single booking record by EventID
        $data['customerbookings'] = $this->ClientModels->retrieveSingleBooking($EventID);

        // Check if data is found, log error if not
        if (empty($data['customerbookings'])) {
            log_message('error', 'No booking data found for EventID: ' . $EventID);
            $data['error'] = 'No booking found for the provided EventID.';
        }

        // Load views with the booking data or error message
        $this->load->view('AdminTemplates/adminHeader');
        $this->load->view('AdminTemplates/adminSidebar');
        $this->load->view('AdminTemplates/adminNavbar');
        $this->load->view('AdminPages/bookings', $data); // Use the search view
        $this->load->view('AdminTemplates/adminFooter');
    }
}
