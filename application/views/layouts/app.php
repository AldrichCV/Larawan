<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= isset($title) ? $title . ' | Larawan' : 'Larawan' ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Optional custom CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/css/custom.css') ?>">

  <style>
    body { 
      min-height: 100vh; 
      background-color: #f3f4f6; 
    }

    .glass { 
      background: rgba(255,255,255,0.85); 
      backdrop-filter: blur(12px); 
    }

    /* Hover effect */
    .nav-link:hover { 
      color: #facc15; /* yellow-400 */
    }

    /* ✅ Active glowing text only (NO background, NO border) */
    .active-glow {
      color: #facc15; 
    }
  </style>
</head>

<body class="font-sans flex flex-col min-h-screen">

  <!-- NAVBAR -->
  <header class="bg-white shadow-md">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
      
      <!-- Logo -->
      <a href="<?= site_url('dashboard') ?>" class="text-2xl font-bold text-gray-800">Larawan</a>

      <!-- Navigation Links -->
      <nav class="hidden md:flex space-x-4 items-center">
        <a href="<?= site_url('dashboard') ?>" 
           class="px-3 py-2 rounded nav-link <?= ($active_menu ?? '') === 'dashboard'
               ? 'active-glow'
               : 'text-gray-700' ?>">
          Home
        </a>

        <a href="<?= site_url('packages') ?>" 
           class="px-3 py-2 rounded nav-link <?= ($active_menu ?? '') === 'packages'
               ? 'active-glow'
               : 'text-gray-700' ?>">
          Packages
        </a>

        <a href="<?= site_url('bookings') ?>" 
           class="px-3 py-2 rounded nav-link <?= ($active_menu ?? '') === 'bookings'
               ? 'active-glow'
               : 'text-gray-700' ?>">
          My Bookings
        </a>

        <a href="<?= site_url('profile') ?>" 
           class="px-3 py-2 rounded nav-link <?= ($active_menu ?? '') === 'profile'
               ? 'active-glow'
               : 'text-gray-700' ?>">
          Profile
        </a>
      </nav>

      <!-- User Info & Logout -->
      <div class="flex items-center space-x-4">
        <span class="text-gray-700">Hello, <?= $this->session->userdata('user_name') ?? 'User' ?>!</span>

        <a href="<?= site_url('auth/UserAuthentication/logout') ?>" 
           id="logoutBtn"
           class="text-yellow-500 hover:text-yellow-600 font-semibold">
          Logout
        </a>

        <!-- Mobile menu button -->
        <button id="mobileMenuBtn" class="md:hidden text-gray-700 focus:outline-none">
          <i class="bi bi-list text-2xl"></i>
        </button>
      </div>

    </div>

    <!-- Mobile menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white shadow-inner">
      <a href="<?= site_url('dashboard') ?>" 
         class="block px-4 py-2 nav-link <?= ($active_menu ?? '') === 'dashboard' ? 'active-glow' : 'text-gray-700' ?>">
        Home
      </a>

      <a href="<?= site_url('packages') ?>" 
         class="block px-4 py-2 nav-link <?= ($active_menu ?? '') === 'packages' ? 'active-glow' : 'text-gray-700' ?>">
        Packages
      </a>

      <a href="<?= site_url('bookings') ?>" 
         class="block px-4 py-2 nav-link <?= ($active_menu ?? '') === 'bookings' ? 'active-glow' : 'text-gray-700' ?>">
        My Bookings
      </a>

      <a href="<?= site_url('profile') ?>" 
         class="block px-4 py-2 nav-link <?= ($active_menu ?? '') === 'profile' ? 'active-glow' : 'text-gray-700' ?>">
        Profile
      </a>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="flex-1 p-6 bg-gray-100">
    <?php if (isset($content)) {
        echo $content;
    } ?>
  </main>

  <!-- FOOTER -->
  <footer class="bg-white shadow-inner mt-auto">
    <div class="container mx-auto px-6 py-4 text-center text-gray-500 text-sm">
      &copy; <?= date('Y') ?> Larawan. All rights reserved.
    </div>
  </footer>

  <!-- Mobile Menu Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const mobileBtn = document.getElementById('mobileMenuBtn');
      const mobileMenu = document.getElementById('mobileMenu');

      if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => {
          mobileMenu.classList.toggle('hidden');
        });
      }

      // Logout confirmation
      const logoutBtn = document.getElementById('logoutBtn');
      if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
          e.preventDefault(); // prevent immediate navigation

          Swal.fire({
            title: 'Are you sure you want to logout?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#facc15', // yellow-400
            cancelButtonColor: '#6b7280',  // gray-500
            confirmButtonText: 'Yes, logout',
            cancelButtonText: 'Cancel'
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = logoutBtn.href;
            }
          });
        });
      }
    });
  </script>

</body>
</html>
