<?php
include 'config.php';
$admin = new Admin();

 if(!isset($_SESSION['id'])){
    header("location:login.php");
}

// Fetch categories from the database, using the 'category' table name
$categories = $admin->ret("SELECT * FROM `category`"); // Using 'category' as per your original code

// Define a set of colors for the category cards
$cardColors = [
    ['bgColor' => '#0d6efd', 'textColor' => '#ffffff'], // Bootstrap Primary Blue
    ['bgColor' => '#198754', 'textColor' => '#ffffff'], // Bootstrap Success Green
    ['bgColor' => '#6f42c1', 'textColor' => '#ffffff'], // Bootstrap Purple
    ['bgColor' => '#fd7e14', 'textColor' => '#ffffff'], // Bootstrap Orange
    ['bgColor' => '#20c997', 'textColor' => '#ffffff'], // Bootstrap Teal
    ['bgColor' => '#6c757d', 'textColor' => '#ffffff'], // Bootstrap Secondary Grey
    ['bgColor' => '#dc3545', 'textColor' => '#ffffff'], // Bootstrap Danger Red
    ['bgColor' => '#0dcaf0', 'textColor' => '#212529'], // Bootstrap Info Cyan (dark text for contrast)
    ['bgColor' => '#ffc107', 'textColor' => '#212529'], // Bootstrap Warning Yellow (dark text for contrast)
];

$colorIndex = 0; // Initialize color index for cycling through colors

// You might also want to check for session here, though home page is usually public
// if(!isset($_SESSION['id'])){
//     header("location:login.php");
// }
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home - AutoSage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Heebo', sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
            padding-top: 70px; /* Add padding to body to prevent content from being hidden by fixed navbar */
        }

        h1 {
            margin: 30px 0 20px;
            text-align: center;
            font-weight: 700;
            color: #212529;
            font-size: 2.5rem; /* Slightly smaller for a more compact look */
        }

        /* Navigation Styling */
        .navbar {
            background-color: #0d6efd;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            position: fixed; /* Make the navbar fixed at the top */
            top: 0;
            width: 100%;
            z-index: 1030; /* Ensure it stays above other content */
            padding-top: 0.5rem; /* Slightly reduced padding */
            padding-bottom: 0.5rem; /* Slightly reduced padding */
        }

        .navbar-brand {
            font-size: 1.6rem; /* Slightly larger brand name */
            font-weight: 700;
            color: white !important;
            transition: color 0.3s ease;
        }
        .navbar-brand:hover {
            color: rgba(255, 255, 255, 0.9) !important;
        }

        .nav-link {
            color: white !important;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.3s ease, background-color 0.3s ease; /* Added background transition */
            padding: 0.4rem 0.8rem; /* Smaller padding for links */
            border-radius: 5px; /* Slightly rounded corners for hover effect */
        }

        .nav-link:hover {
            color: #fff !important; /* Keep white on hover */
            background-color: rgba(255, 255, 255, 0.15); /* Light background on hover */
        }

        .nav-link.active {
            font-weight: bold;
            text-decoration: none; /* Removed underline from active to match hover style */
            background-color: rgba(255, 255, 255, 0.2); /* More prominent background for active link */
        }

        .form-control.me-2 {
            height: calc(1.5em + 0.5rem + 2px); /* Smaller height for search input */
            font-size: 0.9rem; /* Smaller font size for search input */
        }

        .btn-outline-light {
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
            padding: 0.375rem 0.75rem; /* Smaller padding for search button */
            font-size: 0.9rem; /* Smaller font for search button */
        }
        .btn-outline-light:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-color: white;
        }

        /* Carousel Styling */
        .carousel {
            margin: 30px auto;
            max-width: 1200px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .carousel-inner img {
            height: 450px;
            object-fit: cover;
            border-radius: 0;
        }

        /* Categories Section Styling */
        .categories-section {
            margin-top: 60px;
            margin-bottom: 40px;
        }

        .categories-section h2 {
            text-align: center;
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 40px;
        }

        .category-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }

        .category-card .card-body {
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        .category-card .card-title {
            font-size: 1.35rem;
            font-weight: 600;
            margin-bottom: 10px;
            text-decoration: none;
        }

        .category-card .card-text {
            font-size: 0.95rem;
            line-height: 1.4;
            opacity: 0.9;
            margin-bottom: 0;
        }

        .category-card-link {
            text-decoration: none;
            color: inherit;
        }

        /* Footer Styling */
        footer {
            background-color: #212529;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 60px;
            font-size: 0.9rem;
        }
        footer a {
            color: #0d6efd;
            text-decoration: none;
        }
        footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 767.98px) {
            body {
                padding-top: 56px; /* Adjust padding for smaller screens if navbar height changes */
            }
            h1 {
                font-size: 2rem;
            }
            .carousel-inner img {
                height: 300px;
            }
            .categories-section h2 {
                font-size: 1.8rem;
                margin-bottom: 30px;
            }
            .category-card .card-title {
                font-size: 1.2rem;
            }
            .category-card {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>

    <h1>Drive Your Story</h1>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">AutoSage</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="home.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="product.php">Vehicles</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                </ul>
                <form class="d-flex" role="search" action="product.php" method="GET">
                    <input class="form-control me-2" type="search" placeholder="Search vehicles" aria-label="Search" name="search_query">
                    <button class="btn btn-outline-light" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://5.imimg.com/data5/SELLER/Default/2022/1/VJ/KI/IZ/80964257/car-rental-booking-website-design-500x500.jpg" class="d-block w-100" alt="Seamless Vehicle Booking">
            </div>
            <div class="carousel-item">
                <img src="https://images.template.net/112850/free-car-rental-background-0bkxd.jpeg" class="d-block w-100" alt="Wide Selection of Vehicles">
            </div>
            <div class="carousel-item">
                <img src="https://tse4.mm.bing.net/th/id/OIP.FsZtWxvJ6yZQJfXjN7z1LwAAAA?rs=1&pid=ImgDetMain&o=7&rm=3" class="d-block w-100" alt="Affordable Rates">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="container categories-section">
        <h2>Explore By Category</h2>
        <div class="row justify-content-center">
            <?php
            if ($categories->rowCount() > 0) {
                while($category = $categories->fetch(PDO::FETCH_ASSOC)) {
                    // Get the current color scheme based on the color index
                    $currentColor = $cardColors[$colorIndex % count($cardColors)];
                    $colorIndex++; // Increment for the next card
            ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <a href="product.php?category_id=<?php echo $category['id']; ?>" class="category-card-link">
                            <div class="card category-card" style="background-color: <?php echo $currentColor['bgColor']; ?>; color: <?php echo $currentColor['textColor']; ?>;">
                                <div class="card-body">
                                    <h5 class="card-title" style="color: <?php echo $currentColor['textColor']; ?>;"><?php echo $category['cat_name']; ?></h5>
                                    <?php if (!empty($category['cat_description'])) { ?>
                                        <p class="card-text"><?php echo $category['cat_description']; ?></p>
                                    <?php } ?>
                                </div>
                            </div>
                        </a>
                    </div>
            <?php
                }
            } else {
            ?>
                <div class="col-12 text-center py-4">
                    <p class="lead text-muted">No categories found.</p>
                </div>
            <?php
            }
            ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 AutoSage. All Rights Reserved. Designed by Moksha.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>