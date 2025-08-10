<?php
include 'config.php';
$admin = new Admin();

// Get product ID from URL
if (isset($_GET['cat_id'])) {
    $cat_id = $_GET['cat_id'];
    $st = $admin->ret("SELECT * FROM product WHERE cat_id = '$cat_id'");
    $product = $st->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        die("Product not found.");
    }
} else {
    die("Invalid request.");
}

if(!isset($_SESSION['id'])){
    header("location:login.php");
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $product['name']; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
    .product-container { max-width: 900px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .product-img { width: 100%; max-height: 400px; object-fit: contain; }
  </style>
</head>
<body>

<div class="container">
  <div class="product-container">
    <img src="admin/controller/<?php echo $product['image']; ?>" class="product-img" alt="<?php echo $product['name']; ?>">
    
    <h2 class="mt-3"><?php echo $product['name']; ?></h2>
    <p><strong>Price:</strong> ₹<?php echo $product['price']; ?></p>
    <p><strong>Status:</strong> <?php echo $product['status']; ?></p>
    <p><strong>Description:</strong> <?php echo $product['description']; ?></p> <!-- Add a description column in DB if not present -->

    <a href="book.php?cat_id=<?php echo $row['cat_id']; ?>" class="btn btn-primary">Buy Now</a>
   <a href="view.php?cat_id=<?php echo $row['cat_id']; ?>" class="btn btn-secondary">View</a>
  </div>
</div>

</body>
</html>
