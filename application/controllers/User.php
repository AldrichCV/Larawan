<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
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

    public function CreateBooking()
    {
        // Fetch email from session
        $email = $this->session->userdata('email');

        // Prepare the data for the booking
        $data = [
            'CategoryID' => $this->input->post('CategoryID'),
            'email' => $email, // Use the email from session
            'contactNumber' => $this->input->post('contactNumber'),
            'date' => $this->input->post('date'),
            'time' => $this->input->post('time'),
            'packageID' => $this->input->post('packageID'),
            'bookingStatus' => $this->input->post('bookingStatus') !== null ? $this->input->post('bookingStatus') : 0,
        ];

        // Load the model
        $this->load->model('MyModels/ClientModels');

        // Call the method to create the booking
        $this->ClientModels->createBooking($data);

        // Set flash data for success message
        $this->session->set_flashdata('register_success', 'Customer registration successful!');

        // Redirect to the home page
        redirect('MyBookings');
    }

    public function HomePage()
    {
        $this->load->view('UserTemplates/header');
        $this->load->view('UserTemplates/navbar');
        $this->load->view('UserPages/BookReservations');
        $this->load->view('UserPages/Intro');
        $this->load->view('UserPages/Services');
        $this->load->view('UserPages/Features');
        $this->load->view('UserPages/Portfolio');
        $this->load->view('UserPages/Team');
        $this->load->view('UserPages/RecentPosts');
        $this->load->view('UserPages/Contact');
        $this->load->view('UserPages/Client');
        $this->load->view('UserTemplates/footer');
    }
    public function Initials()
    {
        // Enable error reporting for debugging
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        $this->load->model('MyModels/ClientModels');

        // Get email from session
        $userEmail = $this->session->userdata('email');

        if (!$userEmail) {
            die('Email not found in session.');
        }

        // Fetch user details by email
        $user = $this->ClientModels->userNameByEmail($userEmail);

        if ($user) {
            $firstName = $user->firstName;
            $lastName = $user->lastName;
            $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
        } else {
            $initials = 'NA';
        }

        // Set image dimensions to 40px by 40px
        $width = 40;
        $height = 40;

        // Check if GD library is available
        if (!function_exists('imagecreatetruecolor')) {
            die('GD library is not enabled.');
        }

        // Create the image
        $image = imagecreatetruecolor($width, $height);

        // Background color (light blue)
        $bg_color = imagecolorallocate($image, 8, 23, 46);
        imagefill($image, 0, 0, $bg_color);

        // Text color (white)
        $text_color = imagecolorallocate($image, 223, 170, 18);

        // Font settings
        $font = 'C:/xampp/htdocs/Larawan/Elagra.ttf'; // Full path to the font file
        $font_size = 25; // Set font size to 25 (no margin)

        // Ensure font size is an integer (in case of any floating-point errors)
        $font_size = (int) $font_size;

        // Check if the font file exists
        if (!file_exists($font)) {
            die('Font file not found: ' . $font);
        }

        // Function to check if text fits inside the image and adjust font size without margin
        function adjustFontSize($image, $font, $text, $maxWidth, $maxHeight, $font_size)
        {
            $adjusted = false;

            while (!$adjusted) {
                // Calculate text bounding box with current font size
                $text_box = imagettfbbox($font_size, 0, $font, $text);
                $text_width = $text_box[2] - $text_box[0];
                $text_height = $text_box[1] - $text_box[7];

                // If text width or height exceeds available space, reduce font size
                if ($text_width > $maxWidth || $text_height > $maxHeight) {
                    $font_size--;
                } else {
                    $adjusted = true;
                }
            }

            return (int) $font_size; // Ensure font size is an integer
        }

        // Adjust font size based on initials text and available space (no margin)
        $font_size = adjustFontSize($image, $font, $initials, $width, $height, $font_size);

        // Calculate text position to center it inside the available space
        $text_box = imagettfbbox($font_size, 0, $font, $initials);
        $text_width = $text_box[2] - $text_box[0];
        $text_height = $text_box[1] - $text_box[7];
        $x = (int) (($width - $text_width) / 2); // Ensure x is an integer
        $y = (int) ($height / 2 + $text_height / 2); // Ensure y is an integer

        // Add the initials text
        imagettftext($image, $font_size, 0, $x, $y, $text_color, $font, $initials);

        // Directly output the image for testing
        imagepng($image); // Output image as PNG
        imagedestroy($image); // Free memory

        // Ensure no further code is executed
        exit();
    }

    public function MyBookings()
    {
        $this->load->model('MyModels/ClientModels');
        $userEmail = $this->session->userdata('email');

        // If the user is not logged in, redirect to login page
        if (empty($userEmail)) {
            redirect('Books'); // Or wherever you want to redirect when the user is not logged in
        }

        // Retrieve bookings for the logged-in user
        $data['customerbookings'] = $this->ClientModels->getBookingsByEmail($userEmail);

        $this->load->view('UserTemplates/header');
        $this->load->view('UserTemplates/navbar');
        $this->load->view('UserPages/BookReservations');
        $this->load->view('UserPages/Intro');
        $this->load->view('UserPages/BookingTable', $data);
        $this->load->view('UserPages/EditReserve', $data);
        $this->load->view('UserTemplates/footer');
    }

    //For Updating
    public function getBookingDetails($EventID)
    {
        $this->load->model('MyModels/ClientModels');
        // Call the model method to get the event details
        $eventDetails = $this->ClientModels->getEventDetails($EventID);

        // Check if event details are found
        if ($eventDetails) {
            // Send the details as JSON response
            echo json_encode($eventDetails);
        } else {
            // Send an error message if no event found
            echo json_encode(['error' => 'Event not found']);
        }
    }
    // Update booking details

    public function UpdateReservation()
    {
        $email = $this->session->userdata('email');
        $this->load->model('MyModels/ClientModels');

        // Get the EventID from the POST request
        $EventID = $this->input->post('EventID');

        // Prepare the data to update
        $data = [
            'CategoryID' => $this->input->post('CategoryID'),
            'email' => $email, // Use the email from session
            'contactNumber' => $this->input->post('contactNumber'),
            'date' => $this->input->post('date'),
            'time' => $this->input->post('time'),
            'packageID' => $this->input->post('packageID'),
        ];

        // Call the model method to update the booking
        $updated = $this->ClientModels->updateBooking($EventID, $data);

        // Check if the update was successful and send response
        if ($updated) {
            $this->session->set_flashdata('update_success', 'Customer updated successfully!');
            echo json_encode(['success' => true]);
        } else {
            $this->session->set_flashdata('update_error', 'Failed to update customer.');
            echo json_encode(['success' => false]);
        }
    }

    //Delete Booking
    public function cancelBooking($EventID)
    {
        $this->load->model('MyModels/ClientModels');
        // Attempt to update the booking status
        $result = $this->ClientModels->cancelBookingStatus($EventID, 1); // Set status to 1 (canceled)

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Booking canceled successfully.',
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to cancel booking. Please try again.',
            ]);
        }
    }
}
