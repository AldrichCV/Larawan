<?php

defined('BASEPATH') or exit('No direct script access allowed');

class ClientModels extends CI_Model
{
    public function createCustomer($data)
    {
        $this->db->insert('useraccounts', $data);
    }

    public function createBooking($data)
    {
        $this->db->insert('customerbookings', $data);
    }

    public function getClientEmailAndPassword($email, $password)
    {
        // Query to get the user by email
        $this->db->where('email', $email);
        $query = $this->db->get('useraccounts'); // Assuming the table name is 'useraccounts'

        // Check if the user exists and if the password matches
        if ($query->num_rows() > 0) {
            $user = $query->row(); // Get the first row (user)
            // Check if password matches
            if ($password == $user->password) {
                return $user; // Return the user data if credentials are correct
            }
        }

        // Return false if no matching user or incorrect password
        return false;
    }

    public function getBookingsByEmail($email)
    {
        $this->db->where('customerbookings.email', $email);
        $this->db->select('customerbookings.*, packages.packageName');
        $this->db->from('customerbookings');
        // $this->db->join('categories', 'customerbookings.CategoryID = categories.CategoryID', 'left');
        $this->db->join('useraccounts', 'customerbookings.email = useraccounts.email', 'left');
        $this->db->join('packages', 'customerbookings.packageID = packages.packageID', 'left');

        $query = $this->db->get();

        return $query->result();
    }

    public function retrieveBookings()
    {
        $this->db->select(
            "customerbookings.*, categories.CategoryName, packages.packageName, CONCAT(useraccounts.firstName, ' ', useraccounts.lastName) AS customerFullName"
        );
        $this->db->from('customerbookings');
        $this->db->join('categories', 'customerbookings.CategoryID = categories.CategoryID', 'left');
        $this->db->join('useraccounts', 'customerbookings.email = useraccounts.email', 'left');
        $this->db->join('packages', 'customerbookings.packageID = packages.packageID', 'left');

        // Add the condition to exclude canceled bookings
        $this->db->where('customerbookings.canceled', '0'); // Assuming 'canceled' field holds '0' for active bookings and '1' for canceled ones

        $query = $this->db->get();
        return $query->result();
    }

    public function retrieveBookingsforCancelledTable()
    {
        $this->db->select(
            "customerbookings.*, categories.CategoryName, packages.packageName, CONCAT(useraccounts.firstName, ' ', useraccounts.lastName) AS customerFullName"
        );
        $this->db->from('customerbookings');
        $this->db->join('categories', 'customerbookings.CategoryID = categories.CategoryID', 'left');
        $this->db->join('useraccounts', 'customerbookings.email = useraccounts.email', 'left');
        $this->db->join('packages', 'customerbookings.packageID = packages.packageID', 'left');
        $query = $this->db->get();
        return $query->result();
    }

    //For Updating
    public function getBookingDetails($EventID)
    {
        // Ensure the EventID is provided
        if (empty($EventID)) {
            return null;
        }

        // Select only the necessary data from the customerbookings and related tables
        $this->db->select("
                           customerbookings.CategoryID, 
                           customerbookings.contactNumber, 
                           customerbookings.date, 
                           customerbookings.time, 
                           customerbookings.packageID, 
                           categories.CategoryName, 
                           packages.packageName");
        $this->db->from('customerbookings');
        $this->db->join('categories', 'customerbookings.CategoryID = categories.CategoryID', 'left');
        $this->db->join('packages', 'customerbookings.packageID = packages.packageID', 'left');
        $this->db->where('EventID', $EventID);

        // Execute the query
        $query = $this->db->get();

        // Check if the query returns a result
        if ($query->num_rows() > 0) {
            // Return the fetched event details as an associative array
            return $query->row_array();
        } else {
            // Return null if no event found
            return null;
        }
    }

    public function updateBooking($EventID, $data)
    {
        $this->db->where('EventID', $EventID);
        return $this->db->update('customerbookings', $data);
    }

    public function updateStatus($EventID, $bookingStatus)
    {
        // Prepare the data array with the bookingStatus field
        $data = array(
            'bookingStatus' => $bookingStatus,
        );

        // Update the bookingStatus for the given EventId
        $this->db->where('EventID', $EventID);
        return $this->db->update('customerbookings', $data);
    }

    public function retrieveSingleBooking($EventID)
    {
        // Query to fetch a single booking by ID
        $this->db->where('EventID', $EventID); // Adjust 'id' to match your database column name
        $query = $this->db->get('customerbookings'); // Replace 'bookings' with your actual table name

        // Return the result as a single row
        return $query->row_array();
    }

    public function userNameByEmail($email)
    {
        $this->db->select('firstName, lastName');
        $this->db->from('useraccounts'); // Replace with your table name
        $this->db->where('email', $email); // Query by email
        $query = $this->db->get();

        return $query->row(); // Return the user object
    }

    //Delete Booking
    public function cancelBookingStatus($EventID, $canceled)
    {
        if (empty($EventID)) {
            return false;
        }

        // Update the booking status
        $this->db->where('EventID', $EventID);
        return $this->db->update('customerbookings', array('canceled' => $canceled));
    }
}
