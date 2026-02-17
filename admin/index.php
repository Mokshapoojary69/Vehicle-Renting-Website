<?php
include '../config.php';
$admin=new Admin();



if(!isset($_SESSION['id'])){
    header("location:login.php");
}

$catcount=$admin->ret("select * from `category`")->rowCount();
$prodcount=$admin->ret("select * from `product`")->rowCount();
$ordcount=$admin->ret("select * from `bookings`")->rowCount();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DASHMIN - Bootstrap Admin Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

<style>
        /* Your CSS goes here */
        body {
        font-family: 'Heebo', sans-serif; /* Using the font from your template */
        background-color: #f0f2f5; /* A very light, subtle background */
    }

    /* Container Fluid adjustments */
    .container-fluid {
        padding-top: 40px; /* More padding at the top */
        padding-bottom: 40px; /* More padding at the bottom */
    }

    .row.g-4 > div {
        margin-bottom: 30px; /* Increased space between cards vertically */
    }

    /* Enhanced Custom Card Styling */
    .custom-card {
        border-radius: 15px; /* More rounded corners */
        padding: 30px; /* Increased padding inside the card */
        color: #fff; /* Default text color for contrast on dark backgrounds */
        position: relative; /* For potential absolute positioning of elements inside */
        overflow: hidden; /* Ensures content doesn't spill out */
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); /* Softer, larger shadow */
        transition: all 0.4s ease; /* Smooth transition for all properties */
        background-size: 200% 200%; /* For subtle gradient animation */
    }

    /* Hover effect for all cards */
    .custom-card:hover {
        transform: translateY(-12px); /* Lift the card more on hover */
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.2); /* More pronounced shadow on hover */
        background-position: right center; /* Animate gradient on hover */
    }

    /* Color Palette and Gradients for Each Card */

    /* Total Categories Card */
    .col-lg-4:nth-child(1) .custom-card {
        background-image: linear-gradient(135deg, #6DD5ED 0%, #2193B0 100%); /* Blue gradient */
        animation: gradientAnimation 8s ease infinite alternate;
    }

    /* Total Products Card */
    .col-lg-4:nth-child(2) .custom-card {
        background-image: linear-gradient(135deg, #f7b733 0%, #fc4a1a 100%); /* Orange/Red gradient */
        color: #333; /* Darker text for better contrast on lighter gradient */
        animation: gradientAnimation 8s ease infinite alternate;
    }

    /* Total Bookings Card */
    .col-lg-4:nth-child(3) .custom-card {
        background-image: linear-gradient(135deg, #833ab4 0%, #fd1d1d 50%, #fcb045 100%); /* Instagram-like gradient */
        animation: gradientAnimation 8s ease infinite alternate;
    }

    /* Keyframe animation for subtle gradient movement */
    @keyframes gradientAnimation {
        0% { background-position: left center; }
        100% { background-position: right center; }
    }

    /* Metric Title Styling (Enhanced) */
    .card-title-metric {
        font-size: 1.1rem; /* Slightly larger title */
        font-weight: 600; /* Bolder title */
        text-transform: uppercase;
        letter-spacing: 0.08em; /* More letter spacing */
        margin-bottom: 8px; /* More space below title */
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1); /* Subtle text shadow */
        opacity: 0.9;
    }

    /* Metric Value Styling (More prominent) */
    .card-value-metric {
        font-size: 3rem; /* Significantly larger value */
        font-weight: 800; /* Extra bold */
        line-height: 1; /* Tighter line height */
        margin-top: 10px; /* More space above value */
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2); /* More pronounced text shadow */
    }

    /* Responsive adjustments */
    @media (max-width: 991.98px) { /* Adjust for medium devices */
        .custom-card {
            padding: 25px;
            border-radius: 12px;
        }
        .card-value-metric {
            font-size: 2.5rem;
        }
        .card-title-metric {
            font-size: 1rem;
        }
    }

    @media (max-width: 767.98px) { /* Adjust for small devices */
        .custom-card {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        .card-value-metric {
            font-size: 2rem;
        }
        .card-title-metric {
            font-size: 0.9rem;
        }
    }
    </style>



</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <?php include'component/sidebar.php'?>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <?php include'component/navbar.php'?>
            <!-- Navbar End -->

            <!-- starts cards -->

            
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-md-6 col-lg-4">
                <div class="bg-light rounded p-4 custom-card">
                    <p class="card-title-metric mb-0">Total Categories</p>
                    <h3 class="card-value-metric mt-2"><?php echo $catcount; ?></h3> </div>
            </div>

            <div class="col-sm-12 col-md-6 col-lg-4">
                <div class="bg-light rounded p-4 custom-card">
                    <p class="card-title-metric mb-0">Total Products</p>
                    <h3 class="card-value-metric mt-2"><?php echo $prodcount; ?></h3> </div>
            </div>

            <div class="col-sm-12 col-md-6 col-lg-4">
                <div class="bg-light rounded p-4 custom-card">
                    <p class="card-title-metric mb-0">Total Bookings</p>
                    <h3 class="card-value-metric mt-2"><?php echo $ordcount; ?></h3> </div>
            </div>
        </div>
    </div>

            <!-- Footer Start -->
            <?php include'component/footer.php'?>
            <!-- Footer End -->
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>