<?php $this->load->view('admin/layouts/header'); ?>
<?php $this->load->view('admin/layouts/sidebar'); ?>

<div class="content">
    <h1>Edit Booking</h1>
    <form method="post" action="<?php echo base_url('admin/bookings/update/' . $booking->id); ?>">
        <label>User</label><br>
        <select name="user_id" required>
            <?php foreach ($users as $user): ?>
                <option value="<?php echo $user->id; ?>" <?php if ($user->id == $booking->user_id) {
    echo 'selected';
} ?>><?php echo $user->name; ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Package</label><br>
        <select name="package_id" required>
            <?php foreach ($packages as $package): ?>
                <option value="<?php echo $package->id; ?>" <?php if ($package->id == $booking->package_id) {
    echo 'selected';
} ?>><?php echo $package->description; ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Date</label><br>
        <input type="date" name="date" value="<?php echo $booking->date; ?>" required><br><br>

        <label>Status</label><br>
        <select name="status" required>
            <option value="Pending" <?php if ($booking->status == 'Pending') {
                echo 'selected';
            } ?>>Pending</option>
            <option value="Confirmed" <?php if ($booking->status == 'Confirmed') {
                echo 'selected';
            } ?>>Confirmed</option>
            <option value="Cancelled" <?php if ($booking->status == 'Cancelled') {
                echo 'selected';
            } ?>>Cancelled</option>
        </select><br><br>

        <button type="submit">Update Booking</button>
    </form>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
