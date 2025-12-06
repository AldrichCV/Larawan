

<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                 
                        <h4 class="card-title">Customer Bookings</h4>
                           <form action="Search" method="post"class="form-inline my-2 my-lg-0">
      <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
    </form>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>

                                        <th>Event</th>
                                        <th>Contact</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($customerbookings)): ?>
                                        <?php foreach ($customerbookings as $booking): ?>
                                            <tr onclick="openModal('<?php echo $booking->CategoryID; ?>', '<?php echo $booking->contactNumber; ?>', '<?php echo $booking->date; ?>', '<?php echo $booking->time; ?>', '<?php echo $booking->bookingStatus; ?>')">
            
                                                <td><?php echo $booking->CategoryName; ?></td>
                                                <td><?php echo $booking->contactNumber; ?></td>
                                                <td><?php echo $booking->date; ?></td>
                                                <td>
                                                <?php
                                                $time24 = $booking->time;
                                                $time12 = date('g:i A', strtotime($time24));
                                                echo $time12;
                                                ?>
                                                </td>
                                                <td onclick="event.stopPropagation();">
                                                <form action="Status" method="POST" style="display: inline;">
                                                <input type="hidden" name="EventID" value="<?php echo $booking->EventID; ?>" />
                                                <!-- Hidden input to send 'OFF' when unchecked -->
                                                <input type="hidden" name="bookingStatus" value="0" />
                                                <label class="toggleSwitch large">
                                                    <input type="checkbox" name="bookingStatus" value="1" 
                                                        <?php echo $booking->bookingStatus === 'ON'
                                                            ? 'checked'
                                                            : ''; ?> 
                                                        onchange="this.form.submit()" />
                                                    <span>
                                                        <span>OFF</span>
                                                        <span>ON</span>
                                                    </span>
                                                    <a></a>
                                                </label>
                                            </form>

                                            </td>
                                            </tr>
                                            
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6">No bookings available.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


<!-- Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bookingModalLabel">Booking Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              
                <p><strong>Event:</strong> <span id="modalEvent"></span></p>
                <p><strong>Contact:</strong> <span id="modalContact"></span></p>
                <p><strong>Date:</strong> <span id="modalDate"></span></p>
                <p><strong>Time:</strong> <span id="modalTime"></span></p>
                <p><strong>Package:</strong> <span id="modalPackage"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<script>
    function openModal(CategoryName, contact, date, time, packageName) {
        // Set the modal values
        document.getElementById("modalEvent").innerText = CategoryName;
        document.getElementById("modalContact").innerText = contact;
        document.getElementById("modalDate").innerText = date;
        document.getElementById("modalTime").innerText = time;
        document.getElementById("modalPackage").innerText = packageName;

        // Open the modal
        var myModal = new bootstrap.Modal(document.getElementById('bookingModal'));
        myModal.show();
    }
</script>

<script>
    function filterTable() {
        // Get the value of the search input
        const searchValue = document.getElementById("searchInput").value.toLowerCase();
        const table = document.getElementById("customerTable");
        const rows = table.getElementsByTagName("tr");

        // Loop through all table rows (except the header) and hide those that don't match the search query
        for (let i = 1; i < rows.length; i++) {
            const cells = rows[i].getElementsByTagName("td");
            let match = false;

            // Check if any cell in the row contains the search value
            for (let j = 0; j < cells.length; j++) {
                if (cells[j] && cells[j].innerText.toLowerCase().includes(searchValue)) {
                    match = true;
                    break;
                }
            }

            // Show or hide the row based on the match
            rows[i].style.display = match ? "" : "none";
        }
    }
</script>



<style>
        /* Prevent text selection and change the cursor */
        table td {
            user-select: none;  /* Prevent text selection */
            cursor: default;    /* Default cursor (arrow) instead of I-beam */
        }
p {
  margin-bottom: 20px;
}


/*  Toggle Switch  */

.toggleSwitch span span {
  display: none;
}

@media only screen {
  .toggleSwitch {
    display: inline-block;
    height: 18px;
    position: relative;
    overflow: visible;
    padding: 0;
    cursor: pointer;
    width: 40px
  }
  .toggleSwitch * {
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
  }
  .toggleSwitch label,
  .toggleSwitch > span {
    line-height: 20px;
    height: 20px;
    vertical-align: middle;
  }
  .toggleSwitch input:focus ~ a,
  .toggleSwitch input:focus + label {
    outline: none;
  }
  .toggleSwitch label {
    position: relative;
    z-index: 3;
    display: block;
    width: 100%;
  }
  .toggleSwitch input {
    position: absolute;
    opacity: 0;
    z-index: 5;
  }
  .toggleSwitch > span {
    position: absolute;
    left: -50px;
    width: 100%;
    margin: 0;
    padding-right: 50px;
    text-align: left;
    white-space: nowrap;
  }
  .toggleSwitch > span span {
    position: absolute;
    top: 0;
    left: 0;
    z-index: 5;
    display: block;
    width: 50%;
    margin-left: 50px;
    text-align: left;
    font-size: 0.9em;
    width: 100%;
    left: 15%;
    top: -1px;
    opacity: 0;
  }
  .toggleSwitch a {
    position: absolute;
    right: 50%;
    z-index: 4;
    display: block;
    height: 100%;
    padding: 0;
    left: 2px;
    width: 18px;
    background-color: #fff;
    border: 1px solid #CCC;
    border-radius: 100%;
    -webkit-transition: all 0.2s ease-out;
    -moz-transition: all 0.2s ease-out;
    transition: all 0.2s ease-out;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
  }
  .toggleSwitch > span span:first-of-type {
    color: #ccc;
    opacity: 1;
    left: 45%;
  }
  .toggleSwitch > span:before {
    content: '';
    display: block;
    width: 100%;
    height: 100%;
    position: absolute;
    left: 50px;
    top: -2px;
    background-color: #fafafa;
    border: 1px solid #ccc;
    border-radius: 30px;
    -webkit-transition: all 0.2s ease-out;
    -moz-transition: all 0.2s ease-out;
    transition: all 0.2s ease-out;
  }
  .toggleSwitch input:checked ~ a {
    border-color: #fff;
    left: 100%;
    margin-left: -8px;
  }
  .toggleSwitch input:checked ~ span:before {
    border-color: #0097D1;
    box-shadow: inset 0 0 0 30px #0097D1;
  }
  .toggleSwitch input:checked ~ span span:first-of-type {
    opacity: 0;
  }
  .toggleSwitch input:checked ~ span span:last-of-type {
    opacity: 1;
    color: #fff;
  }
  /* Switch Sizes */
  .toggleSwitch.large {
    width: 60px;
    height: 27px;
  }
  .toggleSwitch.large a {
    width: 27px;
  }
  .toggleSwitch.large > span {
    height: 29px;
    line-height: 28px;
  }
  .toggleSwitch.large input:checked ~ a {
    left: 41px;
  }
  .toggleSwitch.large > span span {
    font-size: 1.1em;
  }
  .toggleSwitch.large > span span:first-of-type {
    left: 50%;
  }
  .toggleSwitch.xlarge {
    width: 80px;
    height: 36px;
  }
  .toggleSwitch.xlarge a {
    width: 36px;
  }
  .toggleSwitch.xlarge > span {
    height: 38px;
    line-height: 37px;
  }
  .toggleSwitch.xlarge input:checked ~ a {
    left: 52px;
  }
  .toggleSwitch.xlarge > span span {
    font-size: 1.4em;
  }
  .toggleSwitch.xlarge > span span:first-of-type {
    left: 50%;
  }
}


/*  End Toggle Switch  */
    </style>