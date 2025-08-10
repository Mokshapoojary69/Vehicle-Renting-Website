<?php
include '../config.php';
$admin=new Admin();
// $st=$admin->ret("select * from `product`");



if(!isset($_SESSION['id'])){
    header("location:login.php");
}

 $st=$admin->ret("select * from `product` inner join `category` where `product`. `cat_id`=`category` . `id` ");


if(isset($_GET['id'])){
    $id=$_GET['id'];
    $admin->cud("delete from `product` where `cat_id`='$id'","deleted");   
    if($st){
        header("location:product.php");
    }
}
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
       <?php include 'component/sidebar.php';?>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <?php include 'component/navbar.php';?>
            <!-- Navbar End -->
              <div class="col-sm-12 col-xl-6">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-4">Product Table</h6>
                            <a href="addproduct.php" class="add-btn">Add Product</a>
                            <table class="table">
                                <thead>
                                    <tr>
                                       
                                        <th scope="col">Name</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Image</th>
                                        <th scope="col">Action</th>

                                    </tr>
                                </thead>
                               
                                <tbody>
                                     <?php
                              while($row=$st->fetch(PDO::FETCH_ASSOC)){
                                 ?>
                                    <tr>
                                        
                                        <td><?php echo $row['name'];?></td>
                                        <td><?php echo $row['price'];?></td>
                                         <td><?php echo $row['cat_name'];?></td>
                                        <td><span class="badge bg-success"><?php echo $row['status'];?></span></td>
                                         <td><?php echo $row['description'];?></td>
                                        <td><img src="controller/<?php echo $row['image'];?>" alt="product_image" style="width:50px;height:50px">
                              </td>
                             
                                      
                                        <td> 
                                            <a href="updateproduct.php?id=<?php echo $row['id'];?>" ><button type="button" class="btn btn-info m-2">Edit</button>
                                            <a href="product.php?id=<?php echo $row['cat_id'];?>" ><button type="button" class="btn btn-info m-2">Delete</button>
                                        </td>
                                    </tr>
                                     <?php } ?>
                                </tbody>
                               
                            </table>
                        </div>
                    </div>

           

            <!-- Footer Start -->
          <?php include 'component/footer.php';?>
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