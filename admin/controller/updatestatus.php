<?php
include '../../config.php';
$admin=new Admin();

if(isset($_GET['accept'])){
$id=$_GET['accept'];
$admin ->cud("update `bookings` set `booking_status`='accepted' where `booking_id`='$id'","booked");
echo "<script>
    alert ('booking accepted');
    window.location.href='../booking.php';
    </script>";
}
if(isset($_GET['reject'])){
   $id=$_GET['reject'];
$admin ->cud("update `bookings` set `booking_status`='rejected' where `booking_id`='$id'","booked");
echo "<script>
    alert ('booking rejected');
    window.location.href='../booking.php';
    </script>";
}

?>