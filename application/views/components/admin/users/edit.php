<?php $this->load->view('admin/layouts/header'); ?>
<?php $this->load->view('admin/layouts/sidebar'); ?>

<div class="content">
    <h1>Edit User</h1>
    <form method="post" action="<?php echo base_url('admin/users/update/' . $user->id); ?>">
        <label>Name</label><br>
        <input type="text" name="name" value="<?php echo $user->name; ?>" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" value="<?php echo $user->email; ?>" required><br><br>

        <label>Password (leave blank to keep current)</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit">Update User</button>
    </form>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
