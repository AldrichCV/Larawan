<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Larawan | Create Account</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Axios -->
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>

<body class="font-sans">

<section class="min-h-screen bg-fixed bg-center bg-cover flex items-center justify-center px-6"
         style="background-image: url('<?= base_url('assets/Images/bg.png') ?>');">

  <div class="w-full max-w-2xl bg-white/80 backdrop-blur-xl rounded-2xl shadow-2xl p-10">

    <h2 class="text-3xl text-gray-900 text-center mb-8">Create Your Account</h2>

    <form id="registerForm" class="grid grid-cols-1 md:grid-cols-2 gap-5">

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
        <input type="text" id="first_name" required
               class="w-full rounded-md pl-3 pr-5 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
        <input type="text" id="last_name" required
               class="w-full rounded-md pl-3 pr-5 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400">
      </div>

      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" id="email" required
               class="w-full rounded-md pl-3 pr-5 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400">
      </div>

      <!-- Password with toggle -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
        <div class="relative">
          <input type="password" id="password" required
                 class="w-full rounded-md pl-3 pr-10 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400">
          <i id="togglePassword" class="bi bi-eye absolute right-3 top-1/2 transform -translate-y-1/2 cursor-pointer text-gray-500"></i>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
        <div class="relative">
          <input type="password" id="confirmPassword" required
                 class="w-full rounded-md pl-3 pr-10 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400">
          <i id="toggleConfirmPassword" class="bi bi-eye absolute right-3 top-1/2 transform -translate-y-1/2 cursor-pointer text-gray-500"></i>
        </div>
      </div>

      <div class="md:col-span-2 pt-2">
        <button type="submit"
                class="w-full rounded-full bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-3 transition duration-300 shadow-lg hover:shadow-xl active:scale-95">
          Sign Up
        </button>
      </div>

      <div class="md:col-span-2">
        <p class="text-center text-gray-600 text-sm pt-2">
          Already have an account?
          <a href="<?= site_url('login') ?>" class="text-yellow-500 font-semibold hover:underline">Log in</a>
        </p>
      </div>
    </form>
  </div>
</section>

<script>
// Password toggle functionality
const passwordInput = document.getElementById('password');
const togglePassword = document.getElementById('togglePassword');
togglePassword.addEventListener('click', () => {
    const type = passwordInput.type === 'password' ? 'text' : 'password';
    passwordInput.type = type;
    togglePassword.classList.toggle('bi-eye');
    togglePassword.classList.toggle('bi-eye-slash');
});

const confirmInput = document.getElementById('confirmPassword');
const toggleConfirm = document.getElementById('toggleConfirmPassword');
toggleConfirm.addEventListener('click', () => {
    const type = confirmInput.type === 'password' ? 'text' : 'password';
    confirmInput.type = type;
    toggleConfirm.classList.toggle('bi-eye');
    toggleConfirm.classList.toggle('bi-eye-slash');
});

// Registration form submission
const form = document.getElementById('registerForm');
form.addEventListener('submit', function(e) {
    e.preventDefault();

    const first_name = document.getElementById('first_name').value.trim();
    const last_name = document.getElementById('last_name').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    if (password !== confirmPassword) {
        Swal.fire({ title: 'Error!', text: 'Passwords do not match.', icon: 'error' });
        return;
    }

    axios.post('<?= site_url('auth/UserAuthentication/register') ?>', {
        first_name, last_name, email, password, confirmPassword
    })
    .then(response => {
        const data = response.data;
        if (data.success) {
            Swal.fire({ title: 'Success!', text: data.message, icon: 'success' })
                 .then(() => { window.location.href = '<?= site_url('dashboard') ?>'; });
        } else {
            Swal.fire({ title: 'Error!', text: data.message, icon: 'error' });
        }
    })
    .catch(error => {
        console.error(error);
        Swal.fire({ title: 'Error!', text: 'Unexpected error occurred.', icon: 'error' });
    });
});
</script>

</body>
</html>
