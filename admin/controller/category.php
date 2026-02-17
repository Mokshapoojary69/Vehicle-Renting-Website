<?php 
include '../../config.php';
$admin=new Admin();

if(isset($_POST['add'])){
    $name=$_POST['catname'];
    $desc=$_POST['catdesc'];

   $st=$admin->ret("select * from `category` where `cat_name`='$name'");
   $row=$st->rowCount();
   if($row>0){
    echo "<script>
    alert ('category already exists');
    window.location.href='../category.php';
    </script>";
   }else{
    $stmt=$admin->cud("Insert into `category`(`cat_name`,`cat_description`)values('$name','$desc')","category added");
    if($stmt){
    echo "<script>
    alert ('category added successfully');
    window.location.href='../category.php';
    </script>";
    }
}
}


if(isset($_POST['update'])){
    $name=$_POST['catname'];
    $desc=$_POST['catdesc'];
    $id=$_POST['id'];

    $update=$admin->cud("update `category` set `cat_name`='$name',`cat_description`='$desc' where `id`='$id' ","updated");
    echo "<script>
    alert ('category updated successfully');
    window.location.href='../category.php';
    </script>";
}

//delete code for button
if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    $delete=$admin->cud("delete from `category` where `id`='$id'","catwgory deleted");
    echo "<script>
    alert ('category deleted successfully');
    window.location.href='../category.php';
    </script>";

}

//image
// if(isset($_POST['image'])){
//     $image='uploads/'.basename($_FILES['image']['name']);
//     move_uploaded_file($_FILES['image']['tmp_name'],$image);
// }
?>