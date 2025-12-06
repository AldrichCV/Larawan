<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="container mx-auto space-y-6">

  <!-- WELCOME CARD -->
  <div class="glass rounded-2xl p-6 shadow-lg">
    <h2 class="text-2xl font-bold text-gray-800">
      Welcome back, <?= $this->session->userdata('user_name') ?? 'Client' ?>!
    </h2>
    <p class="text-gray-600 mt-2">
      Here's a summary of your upcoming photography sessions and quick actions.
    </p>
  </div>

  <!-- QUICK ACTIONS -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <a href="<?= site_url(
        'packages',
    ) ?>" class="glass rounded-2xl p-6 shadow-lg hover:scale-105 transition flex items-center justify-center text-center">
      <i class="bi bi-camera-fill text-yellow-400 text-3xl mr-3"></i>
      <div>
        <h3 class="font-bold text-gray-800">Book a New Session</h3>
      </div>
    </a>

    <a href="<?= site_url(
        'packages',
    ) ?>" class="glass rounded-2xl p-6 shadow-lg hover:scale-105 transition flex items-center justify-center text-center">
      <i class="bi bi-card-list text-yellow-400 text-3xl mr-3"></i>
      <div>
        <h3 class="font-bold text-gray-800">View Packages</h3>
      </div>
    </a>

    <a href="<?= site_url(
        'bookings',
    ) ?>" class="glass rounded-2xl p-6 shadow-lg hover:scale-105 transition flex items-center justify-center text-center">
      <i class="bi bi-calendar-check-fill text-yellow-400 text-3xl mr-3"></i>
      <div>
        <h3 class="font-bold text-gray-800">My Bookings</h3>
      </div>
    </a>
  </div>

  <!-- UPCOMING BOOKINGS -->
  <div class="glass rounded-2xl p-6 shadow-lg">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Upcoming Bookings</h2>

    <?php if (!empty($upcoming_bookings)): ?>
      <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
          <thead class="bg-yellow-400 text-gray-900">
            <tr>
              <th class="py-3 px-6 text-left">Date</th>
              <th class="py-3 px-6 text-left">Event</th>
              <th class="py-3 px-6 text-left">Location</th>
              <th class="py-3 px-6 text-left">Status</th>
              <th class="py-3 px-6 text-center">Actions</th>
            </tr>
          </thead>
          <tbody class="text-gray-700">
            <?php foreach ($upcoming_bookings as $booking): ?>
              <tr class="border-b">
                <td class="py-3 px-6"><?= date('M d, Y', strtotime($booking->booking_date)) ?></td>
                <td class="py-3 px-6"><?= $booking->event_name ?? 'N/A' ?></td>
                <td class="py-3 px-6"><?= $booking->location ?? 'N/A' ?></td>
                <td class="py-3 px-6">
                  <span class="px-2 py-1 rounded-full text-white <?= $booking->status === 'Confirmed'
                      ? 'bg-green-500'
                      : ($booking->status === 'Pending'
                          ? 'bg-yellow-400'
                          : 'bg-gray-400') ?>">
                    <?= $booking->status ?>
                  </span>
                </td>
                <td class="py-3 px-6 text-center">
                  <?php $dataBooking = [
                      'id' => $booking->id,
                      'package_id' => $booking->package_id,
                      'package' => ($booking->package_code ?? '') . ' - ' . ($booking->description ?? ''),
                      'date' => date('Y-m-d', strtotime($booking->booking_date)),
                      'time' => $booking->booking_time ?? '',
                      'event_name' => $booking->event_name ?? '',
                      'category_id' => $booking->category_id ?? '',
                      'category' => $booking->category_name ?? '',
                      'location' => $booking->location ?? '',
                      'notes' => $booking->notes ?? '',
                  ]; ?>
                  <button type="button"
                          class="text-blue-500 hover:underline viewBookingBtn"
                          data-booking='<?= htmlspecialchars(json_encode($dataBooking), ENT_QUOTES, 'UTF-8') ?>'>
                      View
                  </button>
                  <button type="button"
                          class="text-red-500 hover:underline ml-3 cancelBookingBtn"
                          data-id="<?= $booking->id ?>">
                      Cancel
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-gray-600">You have no upcoming bookings. Book your first session now!</p>
    <?php endif; ?>
  </div>
</div>

<?php $this->load->view('components/client/booking_details'); ?>

<!-- SweetAlert2 & Axios -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // CANCEL BOOKING
    document.querySelectorAll('.cancelBookingBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            const bookingId = this.dataset.id;

            Swal.fire({
                title: 'Are you sure?',
                text: "This booking will be cancelled.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#facc15',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, cancel it!',
                cancelButtonText: 'No, keep it'
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.post('<?= site_url('Booking/cancel') ?>', { id: bookingId }, {
                      headers: {
                          'X-Requested-With': 'XMLHttpRequest'
                      }
                  })
                  .then(res => {
                      if(res.data.success) {
                          Swal.fire('Cancelled!', 'Your booking has been cancelled.', 'success')
                              .then(() => location.reload());
                      } else {
                          Swal.fire('Error!', res.data.message || 'Failed to cancel booking.', 'error');
                      }
                  })
                  .catch(() => {
                      Swal.fire('Error!', 'Something went wrong.', 'error');
                  });
                }
            });
        });
    });
});
</script>
