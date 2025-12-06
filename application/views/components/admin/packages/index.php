<?php $this->load->view('admin/layouts/header'); ?>
<?php $this->load->view('admin/layouts/sidebar'); ?>

<div class="content">
    <h1>Packages</h1>
    <a href="<?php echo base_url(
        'admin/packages/create',
    ); ?>" style="margin-bottom:10px;display:inline-block;">Add New Package</a>
    <table border="1" cellpadding="10" cellspacing="0" style="width:100%;margin-top:10px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Code</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($packages as $package): ?>
            <tr>
                <td><?php echo $package->id; ?></td>
                <td><?php echo $package->package_code; ?></td>
                <td><?php echo $package->description; ?></td>
                <td>
                    <a href="<?php echo base_url('admin/packages/edit/' . $package->id); ?>">Edit</a> | 
                    <a href="<?php echo base_url(
                        'admin/packages/delete/' . $package->id,
                    ); ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
