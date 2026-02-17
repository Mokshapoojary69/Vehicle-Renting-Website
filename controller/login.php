<?php
include '../config.php';
$admin=new Admin();



if(isset($_POST['login'])){ 
 $email=$_POST['email'];
 $password=$_POST['password']; 

$st=$admin->ret("SELECT * FROM `user` WHERE `email`='$email' and `password`='$password'");
$stmt=$st->fetch(PDO::FETCH_ASSOC);
$row=$st->rowCount();

if($row>0)
{
$_SESSION['id']=$stmt['id'];
echo "successful";
 }else{
echo "failed to login";
}
}
?>