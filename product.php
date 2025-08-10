<?php
include 'config.php';
$admin = new Admin();



 if(!isset($_SESSION['id'])){
    header("location:login.php");
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Products - AutoSage</title> <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    body {
        font-family: 'Heebo', sans-serif; /* Consistent with home and about */
        background-color: #f8f9fa;
        color: #343a40; /* Default text color */
        padding-top: 70px; /* Add padding to body to prevent content from being hidden by fixed navbar */
    }

    /* Main H1 for the page */
    h1 {
        margin: 30px 0 20px; /* Adjusted margin-bottom for consistency */
        text-align: center;
        font-weight: 800;
        color: #007bff; /* Vibrant blue heading color, consistent with about page main H1 */
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        font-size: 2.5rem; /* Smaller for a more compact look, consistent with home.php */
    }

    /* Navigation Styling */
    .navbar {
        background-color: #0d6efd; /* Consistent blue from home.php and about.php */
        box-shadow: 0 2px 8px rgba(0,0,0,0.1); /* Subtle shadow for depth */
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

    /* Search Input & Button - Re-added as they are present in product.php */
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

    /* Footer Styling */
    footer {
        background-color: #212529; /* Consistent dark grey footer from home.php */
        color: white;
        text-align: center;
        padding: 20px 0; /* More padding, consistent with home.php */
        margin-top: 60px; /* More space above footer, consistent with home.php */
        font-size: 0.9rem;
    }
    footer a {
        color: #0d6efd; /* Link color in footer, consistent with home.php */
        text-decoration: none;
    }
    footer a:hover {
        text-decoration: underline;
    }

    /* Existing Product Card Styles (from your original code) */
    .card-img-top { object-fit: contain; height: 300px; }
    .card { box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); transition: 0.3s ease-in-out; }
    .card:hover { transform: scale(1.02); }

    /* Responsive adjustments */
    @media (max-width: 767.98px) {
        body {
            padding-top: 56px; /* Adjust padding for smaller screens if navbar height changes */
        }
        h1 {
            font-size: 2rem;
            margin-bottom: 20px; /* Added margin-bottom for better spacing on mobile */
        }
        .navbar-brand {
            font-size: 1.4rem; /* Adjust brand font size on mobile */
        }
        .nav-link {
            padding: 0.3rem 0.6rem; /* Further reduce padding for links on mobile */
            font-size: 0.95rem; /* Adjust font size on mobile */
        }
        .form-control.me-2 {
            height: calc(1.5em + 0.3rem + 2px); /* Adjust search input height for mobile */
            font-size: 0.85rem; /* Adjust search input font size for mobile */
        }
        .btn-outline-light {
            padding: 0.25rem 0.6rem; /* Adjust search button padding for mobile */
            font-size: 0.85rem; /* Adjust search button font size for mobile */
        }
    }
  </style>
</head>
<body>

<h1>Our Fleet, Your Journey</h1>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">AutoSage</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li> <li class="nav-item"><a class="nav-link active" aria-current="page" href="product.php">Products</a></li> <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
      </ul>
      <form  method="GET"> <input class="form-control me-2" type="search" placeholder="Search vehicles"  name="search" > 
      </form>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="row justify-content-center">

<?php 
if(isset($_GET['search'])){
  $search=$_GET['search'];
 $st=$admin->ret("select * from `product` inner join `category` on `product`. `cat_id`=`category` . `id` where `name` like '%$search%'");
}else{
  $st=$admin->ret("select * from `product` inner join `category` on `product`. `cat_id`=`category` . `id`");

}


while($row = $st->fetch(PDO::FETCH_ASSOC)) { ?>
    <div class="col-md-4 mb-4">
      <div class="card h-100">

       <img src="/ecommerce/admin/controller/<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['name']; ?>">

        <div class="card-body">
          <h5 class="card-title"><?php echo $row['name']; ?></h5>
          <p><strong>Price:</strong> ₹<?php echo $row['price']; ?></p>
          <p><strong>Category:</strong> <?php echo $row['cat_name']; ?></p> <p><strong>Status:</strong> <?php echo $row['status']; ?></p>

          <a href="book.php?cat_id=<?php echo $row['cat_id']; ?>" class="btn btn-primary">Book Now</a>
          <a href="view.php?cat_id=<?php echo $row['cat_id']; ?>" class="btn btn-secondary">View Details</a> </div>
      </div>
    </div>
<?php } ?>

  </div>
</div>

<footer>
  <p>&copy; 2025 AutoSage. All Rights Reserved. Designed by Moksha.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>