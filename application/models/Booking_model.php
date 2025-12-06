<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Booking_model extends CI_Model
{
    protected $table = 'bookings';

    public function getBookingsByUser($user_id)
    {
        return $this->db
            ->select('bookings.*, packages.package_code, packages.description, categories.category_name')
            ->from('bookings')
            ->join('packages', 'bookings.package_id = packages.id', 'left')
            ->join('categories', 'bookings.category_id = categories.id', 'left')
            ->where('client_id', $user_id)
            ->where('status !=', 'canceled')
            ->order_by('booking_date', 'ASC')
            ->get()
            ->result();
    }

    public function getUpcomingBookings($user_id)
    {
        return $this->db
            ->select('bookings.*, packages.package_code, packages.description, categories.category_name')
            ->from('bookings')
            ->join('packages', 'bookings.package_id = packages.id', 'left')
            ->join('categories', 'bookings.category_id = categories.id', 'left')
            ->where('client_id', $user_id)
            ->where('status !=', 'canceled')
            ->order_by('booking_date', 'ASC')
            ->get()
            ->result();
    }

    public function getBookingById($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function createBooking($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function updateBooking($id, $data)
    {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function cancelBooking($id)
    {
        return $this->db->where('id', $id)->update($this->table, ['status' => 'canceled']);
    }

    public function deleteBooking($id)
    {
        return $this->db->where('id', $id)->delete($this->table);
    }
}
