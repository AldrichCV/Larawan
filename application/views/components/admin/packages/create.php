<?php $this->load->view('admin/layouts/header'); ?>
<?php $this->load->view('admin/layouts/sidebar'); ?>

<div class="content">
    <h1>Create Package</h1>
    <form method="post" action="<?php echo base_url('admin/packages/store'); ?>">
        <label>Package Code</label><br>
        <input type="text" name="package_code" required><br><br>

        <label>Description</label><br>
        <textarea name="description" required></textarea><br><br>

        <button type="submit">Create Package</button>
    </form>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
