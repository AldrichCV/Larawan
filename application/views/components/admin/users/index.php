<?php $this->load->view('admin/layouts/header'); ?>
<?php $this->load->view('admin/layouts/sidebar'); ?>

<div class="content">
    <h1>Users</h1>
    <a href="<?php echo base_url(
        'admin/users/create',
    ); ?>" style="margin-bottom:10px;display:inline-block;">Add New User</a>
    <table border="1" cellpadding="10" cellspacing="0" style="width:100%;margin-top:10px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user->id; ?></td>
                <td><?php echo $user->name; ?></td>
                <td><?php echo $user->email; ?></td>
                <td>
                    <a href="<?php echo base_url('admin/users/edit/' . $user->id); ?>">Edit</a> | 
                    <a href="<?php echo base_url(
                        'admin/users/delete/' . $user->id,
                    ); ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
