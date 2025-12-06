<?php $this->load->view('admin/layouts/header'); ?>
<?php $this->load->view('admin/layouts/sidebar'); ?>

<div class="content">
    <h1>Edit Package</h1>
    <form method="post" action="<?php echo base_url('admin/packages/update/' . $package->id); ?>">
        <label>Package Code</label><br>
        <input type="text" name="package_code" value="<?php echo $package->package_code; ?>" required><br><br>

        <label>Description</label><br>
        <textarea name="description" required><?php echo $package->description; ?></textarea><br><br>

        <button type="submit">Update Package</button>
    </form>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
