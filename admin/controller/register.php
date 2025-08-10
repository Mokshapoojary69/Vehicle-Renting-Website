<?php
include '../config.php';
$admin=new Admin();
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=md5($_POST['password']);
    $contact=$_POST['contact'];

    $st=$admin->ret("select * from `user` where `email`='$email'");
    $stmt=$st->fetch(PDO::FETCH_ASSOC);
    $row=$st->rowCount();
    if($row>0){
        echo "email already exists";
    }else{

    $st=$admin->cud("insert into `user`(`name`,`email`,`password`,`contact`)value('$name','$email','$password','$contact')","register");
    if($st){
    echo "register successfully";
}else{
    echo "not registered";
}
    }
}