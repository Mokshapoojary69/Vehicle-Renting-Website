<?php
include '../../config.php';
$admin=new Admin();

if(isset($_POST['add'])){
    $name=$_POST['catname'];
    $cat=$_POST['category'];
    $pri=$_POST['price'];
    $desc=$_POST['catdesc'];
    $stat=$_POST['status'];
    $image='uploads/'.basename($_FILES['img']['name']);
    move_uploaded_file($_FILES['img']['tmp_name'],$image);

    $stmt=$admin->cud("insert into `product`(`name`,`price`,`cat_id`,`description`,`status`,`image`) values('$name','$pri','$cat','$desc','$stat','$image')","added");
    if($stmt){
        echo "<script>
    alert ('vehicle added successfully');
    window.location.href='../product.php';
    </script>";

}
    }

if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    $delete=$admin->cud("delete from `product` where `cat_id`='$id'","category deleted");
    echo "<script>
    alert ('Vehicle added successfully');
    window.location.href='../product.php';
    </script>";
}

if(isset($_POST['update'])){
    $id=$_POST['id'];
    $name=$_POST['name'];
    $price=$_POST['price'];
    $description=$_POST['description'];
    $status=$_POST['status'];
    $category_id=$_POST['category'];

    $image='uploads/'.basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'],$image);
    if($image=="uploads/"){
        $stmt=$admin->cud("update `product` set `name`='$name',`price`='$price',`description`='$description',`status`='$status',`image`='$image',`cat_id`='$category_id' where `id`='$id'","product updated");
    }else{
         $stmt=$admin->cud("update `product` set `name`='$name',`price`='$price',`description`='$description',`status`='$status',`image`='$image',,`cat_id`='$category_id' where `id`='$id'","product updated");
    }
    echo "<script>
    alert ('Vehicle added successfully');
    window.location.href='../product.php';
    </script>";

}


?>