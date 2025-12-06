<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('templates/header'); ?>
</head>
<body>

    <?php $this->load->view('templates/navbar'); ?>

    <main>
        <!-- Main content sections -->
        <?php if (!empty($pages)) {
            foreach ($pages as $page) {
                $this->load->view($page);
            }
        } ?>
    </main>

    <?php $this->load->view('templates/footer'); ?>

</body>
</html>
