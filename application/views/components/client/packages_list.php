<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!-- CONTAINER -->
<div class="container mx-auto space-y-6 py-10">

  <h2 class="text-3xl font-bold text-gray-800 mb-6">Available Packages</h2>

  <?php if (!empty($packages)): ?>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <?php foreach ($packages as $package): ?>
        <div class="glass p-6 rounded-2xl shadow-lg hover:scale-105 transition">
          <h3 class="text-xl font-bold text-gray-800 mb-2"><?= $package->package_code ?></h3>
          <p class="text-gray-700 mb-4"><?= $package->description ?></p>

          <button 
              onclick="openBookingModal(<?= $package->id ?>)" 
              class="px-4 py-2 bg-yellow-400 text-gray-900 rounded hover:bg-yellow-300 transition"
          >
            Book a Session
          </button>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="text-gray-600">No packages available at the moment. Please check back later.</p>
  <?php endif; ?>

</div>

<!-- INCLUDE BOOKING FORM MODAL -->
<?php $this->load->view('components/client/booking_form', ['packages' => $packages, 'categories' => $categories]); ?>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const bookingModal = document.getElementById('bookingModalBackdrop');
    const bookingCancelBtn = document.getElementById('bookingCancelBtn');
    const bookingForm = document.getElementById('bookingForm');
    const packageSelect = document.querySelector('select[name="package_id"]');

    // Open modal and preselect package
    window.openBookingModal = function(packageId = null) {
        if (!bookingModal) return;
        bookingModal.classList.remove('hidden');

        if (packageId && packageSelect) {
            packageSelect.value = packageId;
        }
    }

    // Cancel button closes modal
    if (bookingCancelBtn) {
        bookingCancelBtn.addEventListener('click', () => {
            if (confirm('Are you sure you want to cancel? All changes will be lost.')) {
                bookingModal.classList.add('hidden');
            }
        });
    }

    // Submit booking form via Axios
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

          axios.post(this.action, formData, {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
})

            .then(response => {
                const data = response.data;

                if (data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Your booking has been created.',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        bookingModal.classList.add('hidden');
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message || 'Failed to create booking.',
                        icon: 'error',
                        confirmButtonText: 'Try Again'
                    });
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire({
                    title: 'Error!',
                    text: 'An unexpected error occurred.',
                    icon: 'error',
                    confirmButtonText: 'Try Again'
                });
            });
        });
    }

});
</script>
