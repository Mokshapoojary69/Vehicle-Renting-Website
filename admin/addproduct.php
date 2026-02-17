<?php
include '../config.php';
$admin=new Admin();

$st=$admin->ret("select * from `category`");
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
                            <h6 class="mb-4">Add product</h6>
                            <form method="post" action="controller/vehicles.php"enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Product name</label>
                                    <input type="text" name="catname" class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp">

                                        <label for="exampleInputEmail1" class="form-label">Product price</label>
                                    <input type="number" name="price" class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp">

                                        <label for="exampleInputEmail1" class="form-label">Product category</label>
                                        <select class="form-select" type="text" id="productCategorySelect" name="category" aria-describedby="categoryHelp">
        <option >Select a Category</option> 
        <?php
        while($row=$st->fetch(PDO::FETCH_ASSOC)){?>
        <option value="<?php echo $row['id'];?>"><?php echo $row['cat_name'];?></option>
        <?php } ?>
        
            </select>

                                        <label for="exampleInputEmail1" class="form-label">Status</label>
                                    <div class="form-check">
        <input class="form-check-input" type="radio" name="status" id="statusActive" value="active" checked>
        <label class="form-check-label" for="statusActive">
            Active
        </label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="status" id="statusInactive" value="inactive">
        <label class="form-check-label" for="statusInactive">
            Inactive
        </label>
    </div>
                                    
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputPassword1" class="form-label">Product Description</label>
                                    <input type="text" name="catdesc" class="form-control" id="exampleInputPassword1">
                                </div>


                                <div class="mb-3">
                                    <label for="exampleInputPassword1" class="form-label">Image</label>
                                    <input type="file" name="img" class="form-control" id="exampleInputPassword1">
                                </div>
                               
                                <button type="submit" name="add" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
              
                                            <a href="#" class="btn btn-sm btn-primary">Edit</a>
                                            <a href="#" class="btn btn-sm btn-danger">Delete</a>
                                        </td>
                                    </tr>
                                     <?php  ?>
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