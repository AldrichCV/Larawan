<?php $this->load->view('admin/layouts/header'); ?>
<?php $this->load->view('admin/layouts/sidebar'); ?>

<div class="content">
    <h1>Create User</h1>
    <form method="post" action="<?php echo base_url('admin/users/store'); ?>">
        <label>Name</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Create User</button>
    </form>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
