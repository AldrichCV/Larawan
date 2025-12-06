 <!-- partial:partials/_footer.html -->
 <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
              <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © bootstrapdash.com 2020</span>
              <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"> Free <a href="https://www.bootstrapdash.com/bootstrap-admin-template/" target="_blank">Bootstrap admin templates</a> from Bootstrapdash.com</span>
            </div>
          </footer>
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="template/assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="template/assets/vendors/chart.js/Chart.min.js"></script>
    <script src="template/assets/vendors/progressbar.js/progressbar.min.js"></script>
    <script src="template/assets/vendors/jvectormap/jquery-jvectormap.min.js"></script>
    <script src="template/assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
    <script src="template/assets/vendors/owl-carousel-2/owl.carousel.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="template/assets/js/off-canvas.js"></script>
    <script src="template/assets/js/hoverable-collapse.js"></script>
    <script src="template/assets/js/misc.js"></script>
    <script src="template/assets/js/settings.js"></script>
    <script src="template/assets/js/todolist.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="template/assets/js/dashboard.js"></script>
    <!-- End custom js for this page -->

    <script>
function updateStatus(toggle) {
    // Retrieve the EventId from the data-event-id attribute of the toggle switch
    var eventId = toggle.getAttribute('data-event-id');
    
    // Determine the booking status based on whether the checkbox is checked or not
    var bookingStatus = toggle.checked ? 'ON' : 'OFF';
    
    // Prepare the data to be sent in the POST request
    var formData = new FormData();
    formData.append('EventID', eventId);  // Automatically pass the EventId
    formData.append('bookingStatus', bookingStatus);
    
    // Create a new XMLHttpRequest to send the data to the server
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '<?php echo base_url('controller/updateStatus'); ?>', true);
    
    // Set up the callback function to handle the server response
    xhr.onload = function() {
        if (xhr.status === 200) {
            console.log('Booking status updated successfully!');
        } else {
            alert('Failed to update booking status.');
        }
    };
    
    // Send the form data to the server
    xhr.send(formData);
    
}
</script>



