<div class="sidebar">
    <h4 class="text-center py-3 border-bottom">Larawan Admin</h4>

    <a href="<?= base_url('admin/dashboard') ?>">
        <i class="fas fa-home me-2"></i> Dashboard
    </a>

    <a href="<?= base_url('admin/users') ?>">
        <i class="fas fa-users me-2"></i> Users
    </a>

    <a href="<?= base_url('admin/bookings') ?>">
        <i class="fas fa-calendar-check me-2"></i> Bookings
    </a>

    <a href="<?= base_url('admin/packages') ?>">
        <i class="fas fa-box-open me-2"></i> Packages
    </a>

    <hr class="bg-light">

    <a href="<?= base_url('admin/logout') ?>" onclick="return confirm('Logout?')">
        <i class="fas fa-sign-out-alt me-2"></i> Logout
    </a>
</div>

<!-- MAIN CONTENT AREA -->
<div class="w-100">
    <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Admin Dashboard</h5>
        <span class="text-muted">Welcome, Admin</span>
    </div>
