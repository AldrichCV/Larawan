<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div id="bookingModalBackdrop" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">

    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg p-6">

        <h2 class="text-2xl font-bold text-gray-800 mb-4">Book a Photography Session</h2>

        <form id="bookingForm" class="space-y-4" method="POST" action="<?= site_url('Booking/create') ?>">

            <!-- Package Select -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Package</label>
                <select name="package_id" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <option value="" disabled selected>Select a package</option>
                    <?php foreach ($packages as $package): ?>
                        <option value="<?= $package->id ?>"><?= $package->package_code ?> - <?= $package->description ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Booking Date -->
            <div class="flex gap-4">
                <div class="w-1/2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Booking Date</label>
                    <input type="date" name="booking_date" required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
                <div class="w-1/2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Booking Time</label>
                    <input type="time" name="booking_time" required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
            </div>

             <!-- Event Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Event Name</label>
                <input type="text" name="event_name" required placeholder="Enter the name of the event" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <!-- Category -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Category</label>
                <select name="category_id" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <option value="" disabled selected>Select a category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category->id ?>"><?= $category->category_name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>


            <!-- Location -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                <input type="text" name="location" required placeholder="Enter the location" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <!-- Notes -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Additional Notes</label>
                <textarea name="notes" rows="3" placeholder="Any special instructions..." class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400"></textarea>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-3 mt-4">
                <button type="button" id="bookingCancelBtn" class="px-4 py-2 rounded-full bg-gray-400 text-white hover:bg-gray-500 transition">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded-full bg-yellow-400 text-gray-900 font-semibold hover:bg-yellow-300 transition">Book Now</button>
            </div>

        </form>
    </div>
</div>
