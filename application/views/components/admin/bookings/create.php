<?php $this->load->view('/layouts/shared/header'); ?>
<?php $this->load->view('/layouts/shared/sidebar'); ?>

<div class="content">
    <h1>Create Booking</h1>
    <form method="post" action="<?php echo base_url('admin/bookings/store'); ?>">
        <label>User</label><br>
        <select name="user_id" required>
            <?php foreach ($users as $user): ?>
                <option value="<?php echo $user->id; ?>"><?php echo $user->name; ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Package</label><br>
        <select name="package_id" required>
            <?php foreach ($packages as $package): ?>
                <option value="<?php echo $package->id; ?>"><?php echo $package->description; ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Date</label><br>
        <input type="date" name="date" required><br><br>

        <label>Status</label><br>
        <select name="status" required>
            <option value="Pending">Pending</option>
            <option value="Confirmed">Confirmed</option>
            <option value="Cancelled">Cancelled</option>
        </select><br><br>

        <button type="submit">Create Booking</button>
    </form>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
