<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!-- Booking Details / Edit Modal -->
<div id="bookingDetailsBackdrop" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4" id="bookingModalTitle">Booking Details</h2>

        <!-- Edit Form -->
        <form id="bookingDetailsForm" class="space-y-4 hidden" method="POST" action="<?= site_url('Booking/update') ?>">
            <input type="hidden" name="booking_id" id="editBookingId">

            <!-- Package Select -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Package</label>
                <select name="package_id" id="editPackage" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <option value="" disabled>Select a package</option>
                    <?php foreach ($packages as $package): ?>
                        <option value="<?= $package->id ?>"><?= $package->package_code ?> - <?= $package->description ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Booking Date & Time -->
            <div class="flex gap-4">
                <div class="w-1/2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Booking Date</label>
                    <input type="date" name="booking_date" id="editDate" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
                <div class="w-1/2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Booking Time</label>
                    <input type="time" name="booking_time" id="editTime" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
            </div>

            <!-- Event Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Event Name</label>
                <input type="text" name="event_name" id="editEvent" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <!-- Category Select -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Category</label>
                <select name="category_id" id="editCategory" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <option value="" disabled>Select a category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category->id ?>"><?= $category->category_name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Location -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                <input type="text" name="location" id="editLocation" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <!-- Notes -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Additional Notes</label>
                <textarea name="notes" id="editNotes" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400"></textarea>
            </div>

            <div class="flex justify-end gap-3 mt-4">
                <button type="button" id="bookingCancelBtn" class="px-4 py-2 rounded-full bg-gray-400 text-white hover:bg-gray-500 transition">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded-full bg-yellow-400 text-gray-900 font-semibold hover:bg-yellow-300 transition">Save Changes</button>
            </div>
        </form>

        <!-- Display Only Details -->
        <div id="bookingDetailsDisplay" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Package</label>
                <p id="detailPackage" class="text-gray-900 font-semibold"></p>
            </div>

            <div class="flex gap-4">
                <div class="w-1/2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Booking Date</label>
                    <p id="detailDate" class="text-gray-900 font-semibold"></p>
                </div>
                <div class="w-1/2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Booking Time</label>
                    <p id="detailTime" class="text-gray-900 font-semibold"></p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Event Name</label>
                <p id="detailEvent" class="text-gray-900 font-semibold"></p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <p id="detailCategory" class="text-gray-900 font-semibold"></p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                <p id="detailLocation" class="text-gray-900 font-semibold"></p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Additional Notes</label>
                <p id="detailNotes" class="text-gray-900 font-semibold"></p>
            </div>

            <div class="flex justify-end mt-4 gap-3">
                <button type="button" id="editBookingBtn" class="px-4 py-2 rounded-full bg-blue-500 text-white hover:bg-blue-600 transition">Edit</button>
                <button type="button" id="bookingCloseBtn" class="px-4 py-2 rounded-full bg-gray-400 text-white hover:bg-gray-500 transition">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Include SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const backdrop = document.getElementById('bookingDetailsBackdrop');
    const displaySection = document.getElementById('bookingDetailsDisplay');
    const formSection = document.getElementById('bookingDetailsForm');
    const editBtn = document.getElementById('editBookingBtn');
    const closeBtn = document.getElementById('bookingCloseBtn');
    const cancelBtn = document.getElementById('bookingCancelBtn');
    const viewBtns = document.querySelectorAll('.viewBookingBtn');

    // Open modal in display mode
    viewBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const booking = JSON.parse(btn.dataset.booking);

            // Format date and time
            let displayDate = '';
            let displayTime = '';
            if (booking.date) {
                const dateObj = new Date(booking.date + 'T' + (booking.time || '00:00'));
                displayDate = dateObj.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
                displayTime = dateObj.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
            }

            // Fill display mode
            document.getElementById('detailPackage').textContent = booking.package || '';
            document.getElementById('detailDate').textContent = displayDate;
            document.getElementById('detailTime').textContent = displayTime;
            document.getElementById('detailEvent').textContent = booking.event_name || '';
            document.getElementById('detailCategory').textContent = booking.category || '';
            document.getElementById('detailLocation').textContent = booking.location || '';
            document.getElementById('detailNotes').textContent = booking.notes || '';

            // Fill edit form
            document.getElementById('editBookingId').value = booking.id || '';
            document.getElementById('editPackage').value = booking.package_id ? booking.package_id.toString() : '';
            document.getElementById('editCategory').value = booking.category_id ? booking.category_id.toString() : '';
            document.getElementById('editDate').value = booking.date || '';
            document.getElementById('editTime').value = booking.time || '';
            document.getElementById('editEvent').value = booking.event_name || '';
            document.getElementById('editLocation').value = booking.location || '';
            document.getElementById('editNotes').value = booking.notes || '';

            displaySection.classList.remove('hidden');
            formSection.classList.add('hidden');
            backdrop.classList.remove('hidden');
            document.getElementById('bookingModalTitle').textContent = 'Booking Details';
        });
    });

    // Switch to edit mode
    editBtn.addEventListener('click', () => {
        displaySection.classList.add('hidden');
        formSection.classList.remove('hidden');
        document.getElementById('bookingModalTitle').textContent = 'Edit Booking';
    });

    // Close modal
    [closeBtn, cancelBtn].forEach(btn => {
        btn.addEventListener('click', () => {
            backdrop.classList.add('hidden');
            displaySection.classList.remove('hidden');
            formSection.classList.add('hidden');
            document.getElementById('bookingModalTitle').textContent = 'Booking Details';
        });
    });

    // AJAX form submission with SweetAlert confirmation
    formSection.addEventListener('submit', function(e) {
        e.preventDefault();
        const bookingId = document.getElementById('editBookingId').value;
        const formData = new FormData(formSection);

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you want to save the changes to this booking?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#facc15',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, save it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('<?= site_url('Booking/update') ?>/' + bookingId, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: 'Booking updated successfully.',
                            confirmButtonColor: '#facc15'
                        }).then(() => location.reload());
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops!',
                            text: data.message || 'Failed to update booking.',
                        });
                    }
                })
                .catch(err => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong. Please try again.',
                    });
                    console.error(err);
                });
            }
        });
    });
});
</script>
