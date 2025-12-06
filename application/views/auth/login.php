<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Larawan | Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    .parallax {
      background-image: url('assets/Images/bg.png');
      background-attachment: fixed;
      background-position: center;
      background-repeat: no-repeat;
      background-size: cover;
    }
    .glass {
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(12px);
    }
  </style>
</head>
<body class="font-sans">

  <section class="min-h-screen flex items-center justify-center parallax px-6">
    <div class="w-full max-w-md">
      <div class="glass rounded-3xl shadow-2xl p-10">
        <h2 class="text-3xl text-center text-gray-800 mb-8">Welcome Back</h2>

        <!-- LOGIN FORM -->
        <form id="loginForm" class="space-y-6">

          <!-- Email -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email address</label>
            <div class="relative">
              <i class="bi bi-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
              <input 
                type="email" 
                id="email" 
                required
                class="w-full rounded-md pl-12 pr-5 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400"
              >
            </div>
          </div>

          <!-- Password with toggle -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <div class="relative">
              <i class="bi bi-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
              <input 
                type="password" 
                id="password" 
                required
                class="w-full rounded-md pl-12 pr-10 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400"
              >
              <i id="togglePassword" class="bi bi-eye absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-gray-500"></i>
            </div>
          </div>

          <!-- Remember & Forgot -->
          <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2 text-gray-600">
              <input type="checkbox" class="rounded border-gray-300 text-yellow-400 focus:ring-yellow-400" checked>
              Remember me
            </label>
            <a href="#" class="text-gray-500 hover:text-yellow-500 transition">Forgot password?</a>
          </div>

          <!-- Submit Button -->
          <button type="submit"
            class="w-full py-3 rounded-full bg-gradient-to-r from-yellow-400 to-yellow-300 text-gray-900 font-bold hover:scale-105 transition shadow-lg">
            Log In
          </button>

          <!-- Register Link -->
          <p class="text-center text-sm text-gray-600">
            Don't have an account?
            <a href="register" class="text-yellow-500 font-semibold hover:underline">Sign up</a>
          </p>

        </form>
      </div>
    </div>
  </section>

  <!-- Axios for AJAX -->
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

  <!-- LOGIN SCRIPT -->
  <script>
    // Password toggle
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    togglePassword.addEventListener('click', () => {
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
        togglePassword.classList.toggle('bi-eye');
        togglePassword.classList.toggle('bi-eye-slash');
    });

    // Login form submission
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;

      axios.post('auth/UserAuthentication/login', new URLSearchParams({
        email: email,
        password: password
      }))
      .then(response => {
        const data = response.data;

        if (data.success) {
          Swal.fire({
            title: 'Success!',
            text: 'You have successfully logged in.',
            icon: 'success',
            confirmButtonText: 'OK'
          }).then(() => {
            window.location.href = 'dashboard';
          });
        } else {
          Swal.fire({
            title: 'Error!',
            text: data.message || 'Invalid email or password.',
            icon: 'error',
            confirmButtonText: 'Try Again'
          });
        }
      })
      .catch(error => {
        console.error('Error:', error);
        Swal.fire({
          title: 'Error!',
          text: 'An unexpected error occurred. Please try again later.',
          icon: 'error',
          confirmButtonText: 'Try Again'
        });
      });
    });
  </script>

</body>
</html>
