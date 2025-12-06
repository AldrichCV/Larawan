<?php $this->load->view('/layouts/shared/header'); ?>
<?php $this->load->view('/layouts/shared/sidebar'); ?>

<div class="content">
    <h1>Admin Dashboard</h1>
    <div class="stats-cards" style="display:flex;gap:20px;margin-top:20px;">
        <div style="padding:20px;background:#4caf50;color:#fff;border-radius:8px;">
            <h3>Total Users</h3>
            <p><?php echo $total_users ?? 0; ?></p>
        </div>
        <div style="padding:20px;background:#2196f3;color:#fff;border-radius:8px;">
            <h3>Total Bookings</h3>
            <p><?php echo $total_bookings ?? 0; ?></p>
        </div>
        <div style="padding:20px;background:#ff9800;color:#fff;border-radius:8px;">
            <h3>Total Packages</h3>
            <p><?php echo $total_packages ?? 0; ?></p>
        </div>
    </div>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
