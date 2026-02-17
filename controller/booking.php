

<?php
include '../config.php';
$admin=new Admin();



if(isset($_POST['button'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $location=$_POST['location'];
    $number=$_POST['number'];
    $pickup=$_POST['pickup'];
    $due=$_POST['due'];
    $message=$_POST['message'];
    $id=$_POST['vehicle_id'];
    $userid=$_SESSION['id'];
   
    

    $stmt=$admin->cud("insert into `bookings`(`username`,`email`,`location`,`number`,`pickup`,`due`,`message`,`vehicle_id`,`booking_status`,`user_id`) values('$name','$email','$location','$number','$pickup','$due','$message','$id','pending','$userid')","BOOK");
    if($stmt){
        echo "<script>alert('Booking sucessful');window.location.href='../book.php';</script>";
    }else{
        echo "<script>alert('Booking sucessful');window.location.href='../book.php';</script>";
    }

}
?>
    