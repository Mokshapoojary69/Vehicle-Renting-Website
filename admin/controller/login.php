<?php
include '../../config.php';
$admin=new Admin();

if(isset($_POST['login'])){ 
 $email=$_POST['email'];
 $password=$_POST['password']; 

$st=$admin->ret("SELECT * FROM `admin` WHERE `email`='$email' and `password`='$password'");
$stmt=$st->fetch(PDO::FETCH_ASSOC);
$row=$st->rowCount();

if($row>0)
{
$_SESSION['id']=$stmt['id'];
$_SESSION['name']=$stmt['name'];
// echo "successful";


 echo "<script>
    alert ('login successfully');
    window.location.href='../index.php';
    </script>";
 }else{
// echo "failed to login";

 echo "<script>
    alert ('vehicle added successfully');
    window.location.href='../login.php';
    </script>";
}
}
?>