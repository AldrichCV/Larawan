<?php $this->load->view('admin/layouts/header'); ?>
<?php $this->load->view('admin/layouts/sidebar'); ?>

<div class="content">
    <h1>Bookings</h1>
    <a href="<?php echo base_url(
        'admin/bookings/create',
    ); ?>" style="margin-bottom:10px;display:inline-block;">Add New Booking</a>
    <table border="1" cellpadding="10" cellspacing="0" style="width:100%;margin-top:10px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Package</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $booking): ?>
            <tr>
                <td><?php echo $booking->id; ?></td>
                <td><?php echo $booking->user_name; ?></td>
                <td><?php echo $booking->package_name; ?></td>
                <td><?php echo $booking->date; ?></td>
                <td><?php echo $booking->status; ?></td>
                <td>
                    <a href="<?php echo base_url('admin/bookings/edit/' . $booking->id); ?>">Edit</a> | 
                    <a href="<?php echo base_url(
                        'admin/bookings/delete/' . $booking->id,
                    ); ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
