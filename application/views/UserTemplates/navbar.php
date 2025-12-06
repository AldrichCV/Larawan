<body class="index-page">
<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between">

        <a href="<?php echo base_url(); ?>HomePage" class="logo d-flex align-items-center me-auto me-xl-0">
            <!-- Uncomment the line below if you also wish to use an image logo -->
            <img src="<?php echo base_url(); ?>assets/Images/Larawan.jpg" alt="">
            <h1 class="sitename">Larawan</h1><span></span>
        </a>

        <nav id="navmenu" class="navmenu">
        <ul>  
            <li><a href="<?php echo base_url('HomePage#Home'); ?>" class="active">Home</a></li>
        
            <li><a href="<?php echo base_url('HomePage#Services'); ?>">Services</a></li>

            <li><a href="<?php echo base_url('HomePage#Portfolio'); ?>">Portfolio</a></li>
            <li><a href="<?php echo base_url('HomePage#Team'); ?>">Team</a></li>
            <li><a href="<?php echo base_url('HomePage#Contact'); ?>">Contact</a></li>
            <li><a href="MyBookings">My Bookings</a></li>
            <button type="button" class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#reservationModal">
                Book Now
            </button>

            <!-- Profile Image -->
            <img class="img-xs rounded profile-image" src="<?php echo base_url(
                'User/Initials'
            ); ?>" alt="Profile Image">


        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
    </div>
</header>

<style>
/* Image size and spacing */
.img-xs {
    width: 40px;
    height: 40px;
    margin-left: 10px; /* Space to the left of the image */
    margin-right: 10px; /* Space to the right of the image */
    border-radius: 50%; /* Ensures the image is perfectly rounded */
}

/* Button styles */
.btn-custom {
    background-color: #08172e;
    border-color: #08172e;
    color: white; /* Ensures the text is readable */
}

.btn-custom:hover {
    background-color: #ffffff; /* White background on hover */
    border-color: #ffffff;
    color: #08172e; /* Dark text on hover */
}
</style>
<body class="index-page">
<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between">

        <a href="<?php echo base_url(); ?>HomePage" class="logo d-flex align-items-center me-auto me-xl-0">
            <!-- Uncomment the line below if you also wish to use an image logo -->
            <img src="<?php echo base_url(); ?>assets/Images/Larawan.jpg" alt="">
            <h1 class="sitename">Larawan</h1><span></span>
        </a>

        <nav id="navmenu" class="navmenu">
        <ul>  
            <li><a href="<?php echo base_url('HomePage#Home'); ?>" class="active">Home</a></li>
        
            <li><a href="<?php echo base_url('HomePage#Services'); ?>">Services</a></li>

            <li><a href="<?php echo base_url('HomePage#Portfolio'); ?>">Portfolio</a></li>
            <li><a href="<?php echo base_url('HomePage#Team'); ?>">Team</a></li>
            <li><a href="<?php echo base_url('HomePage#Contact'); ?>">Contact</a></li>
            <li><a href="MyBookings">My Bookings</a></li>
            <button type="button" class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#reservationModal">
                Book Now
            </button>

            <!-- Profile Image -->
            <img class="img-xs rounded profile-image" src="<?php echo base_url(
                'User/Initials'
            ); ?>" alt="Profile Image">
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
    </div>
</header>

<style>
/* Image size and spacing */
.img-xs {
    width: 40px;
    height: 40px;
    margin-left: 10px; /* Space to the left of the image */
    margin-right: 10px; /* Space to the right of the image */
    border-radius: 50%; /* Ensures the image is perfectly rounded */
}

/* Button styles */
.btn-custom {
    background-color: #08172e;
    border-color: #08172e;
    color: white; /* Ensures the text is readable */
}

.btn-custom:hover {
    background-color: #ffffff; /* White background on hover */
    border-color: #ffffff;
    color: #08172e; /* Dark text on hover */
}
</style>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>