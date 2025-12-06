<footer id="footer" class="footer position-relative light-background">
 
  </div>
</div>

<div class="container copyright text-center mt-4">
  <p>© <span>Copyright</span> <strong class="sitename">Append</strong> <span>All Rights Reserved</span></p>
  <div class="credits">
    <!-- All the links in the footer should remain intact. -->
    <!-- You can delete the links only if you've purchased the pro version. -->
    <!-- Licensing information: https://bootstrapmade.com/license/ -->
    <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
    Designed by <a href="<?php echo base_url(); ?>assets/https://localhost/WedSet ">IT</a> Distributed By <a href="localhost/WedSet">CCS</a>
  </div>
</div>

</footer>

<!-- Scroll Top -->
<a href="<?php echo base_url(); ?>assets/assets/#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>


<!-- Vendor JS Files -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

<!-- Main JS File -->
<script src="assets/js/main.js"></script>

<script>
function editBooking(button) {
    // Retrieve the EventID from the data-event-id attribute of the button
    var eventId = button.getAttribute('data-event-id');
    
    // Create a new XMLHttpRequest to fetch the booking details
    var xhr = new XMLHttpRequest();
    xhr.open('GET', `/getBookingDetails/${EventId}`, true); // Replace with the correct server endpoint
    
    // Set up the callback function to handle the server response
    xhr.onload = function () {
        if (xhr.status === 200) {
            try {
                // Parse the response JSON data
                var data = JSON.parse(xhr.responseText);

                // Populate the modal fields with the fetched data
                document.getElementById('EventID').value = data.EventID;
                document.getElementById('CategoryID').value = data.CategoryID;
                document.getElementById('contactNumber').value = data.contactNumber;
                document.getElementById('date').value = data.date;
                document.getElementById('time').value = data.time;
                document.getElementById('packageID').value = data.packageID;

                // Show the modal
                const editModal = new bootstrap.Modal(document.getElementById('editReservationModal'));
                editModal.show();
            } catch (e) {
                console.error('Error parsing response JSON:', e);
                alert('Failed to load booking details.');
            }
        } else {
            console.error('Failed to fetch booking details. HTTP Status:', xhr.status);
            alert('An error occurred while fetching booking details.');
        }
    };

    // Send the request to the server
    xhr.send();
}
</script>
