<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="container mx-auto space-y-6">

    <h2 class="text-2xl font-bold text-gray-800 mb-4">My Bookings</h2>

    <?php if (!empty($bookings)): ?>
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
                    <?php foreach ($bookings as $booking): ?>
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
                                    <?= $booking->status ?? 'N/A' ?>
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
                                        data-booking='<?= htmlspecialchars(
                                            json_encode($dataBooking),
                                            ENT_QUOTES,
                                            'UTF-8',
                                        ) ?>'>
                                    View
                                </button>

                                <?php if ($booking->status !== 'Canceled'): ?>
                                    <button type="button"
                                            class="text-red-500 hover:underline ml-3 cancelBookingBtn"
                                            data-id="<?= $booking->id ?>">
                                        Cancel
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="text-gray-600">
            You have no bookings yet. 
            <a href="<?= site_url('packages') ?>" class="text-yellow-500 hover:underline">Book a session now</a>.
        </p>
    <?php endif; ?>

</div>

<!-- Include the Booking Details Modal Component -->
<?php $this->load->view('components/client/booking_details'); ?>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Axios CDN -->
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
                    // AJAX POST to cancel
                    axios.post('<?= site_url('Booking/cancel') ?>', { id: bookingId })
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
